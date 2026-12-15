<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\AssetTransfer;
use App\Models\HandoverDocument;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AssetService
{
    /**
     * Register a new asset and generate QR code
     */
    public function registerAsset(array $data, ?object $photoFile = null, ?User $creator = null): Asset
    {
        return DB::transaction(function () use ($data, $photoFile, $creator) {
            $creator = $creator ?? auth()->user();
            $code = $data['asset_code'] ?? DocumentNumberService::generate('AST');

            $photoPath = null;
            if ($photoFile) {
                $photoPath = $photoFile->store('assets/photos', 'public');
            }

            // Generate QR code pointing to scan route
            $scanUrl = url("/scan/{$code}");
            $qrRelativePath = "assets/qrcodes/{$code}.svg";

            $options = new QROptions([
                'outputInterface' => \chillerlan\QRCode\Output\QRMarkupSVG::class,
                'outputBase64' => false,
                'addQuietzone' => true,
            ]);
            $svgContent = (new QRCode($options))->render($scanUrl);
            Storage::disk('public')->put($qrRelativePath, $svgContent);

            $asset = Asset::create([
                'asset_code' => $code,
                'name' => $data['name'],
                'category_id' => $data['category_id'],
                'brand_model' => $data['brand_model'] ?? null,
                'serial_number' => $data['serial_number'] ?? null,
                'acquisition_date' => $data['acquisition_date'] ?? $data['purchase_date'] ?? now()->toDateString(),
                'acquisition_value' => $data['acquisition_value'] ?? $data['purchase_price'] ?? 0,
                'location_id' => $data['location_id'] ?? null,
                'department_id' => $data['department_id'] ?? null,
                'user_id' => $data['user_id'] ?? null,
                'condition' => $data['condition'] ?? 'Baik',
                'status' => 'Tersedia',
                'photo_path' => $photoPath,
                'qr_path' => $qrRelativePath,
                'description' => $data['description'] ?? null,
            ]);

            AuditService::log('asset_registered', $asset, null, $asset->toArray());

            return $asset;
        });
    }

    /**
     * Submit loan request
     */
    public function requestLoan(Asset $asset, array $data, User $borrower): AssetLoan
    {
        if ($asset->status !== 'Tersedia') {
            throw new Exception("Aset '{$asset->name}' sedang tidak tersedia untuk dipinjam (Status saat ini: {$asset->status}).");
        }

        $loanNumber = DocumentNumberService::generate('LND');

        $loan = AssetLoan::create([
            'loan_number' => $loanNumber,
            'asset_id' => $asset->id,
            'user_id' => $borrower->id,
            'department_id' => $borrower->department_id,
            'loan_date' => $data['loan_date'],
            'expected_return_date' => $data['expected_return_date'],
            'purpose' => $data['purpose'],
            'status' => 'Diajukan',
            'notes' => $data['notes'] ?? null,
        ]);

        AuditService::log('asset_loan_requested', $loan, null, $loan->toArray());

        return $loan;
    }

    /**
     * Process handover of approved loan
     */
    public function handoverLoan(AssetLoan $loan, User $admin): HandoverDocument
    {
        return DB::transaction(function () use ($loan, $admin) {
            $asset = Asset::where('id', $loan->asset_id)->lockForUpdate()->firstOrFail();
            if ($asset->status !== 'Tersedia') {
                throw new Exception("Aset tidak berstatus Tersedia saat serah terima.");
            }

            $asset->status = 'Dipinjam';
            $asset->save();

            $loan->update([
                'status' => 'Dipinjam',
                'handover_by' => $admin->id,
            ]);

            $baNumber = DocumentNumberService::generate('BA');
            $doc = HandoverDocument::create([
                'document_number' => $baNumber,
                'document_type' => 'loan',
                'reference_id' => $loan->id,
                'handed_by' => $admin->id,
                'received_by' => $loan->user_id,
                'date' => now()->toDateString(),
                'notes' => "Serah terima peminjaman aset {$asset->name} (#{$loan->loan_number})",
            ]);

            AuditService::log('asset_loan_handover', $loan, null, ['handover_doc' => $baNumber]);

            return $doc;
        });
    }

    /**
     * Process asset return
     */
    public function returnLoan(AssetLoan $loan, User $admin, ?string $condition = 'Baik', ?string $notes = null): HandoverDocument
    {
        return DB::transaction(function () use ($loan, $admin, $condition, $notes) {
            $asset = Asset::where('id', $loan->asset_id)->lockForUpdate()->firstOrFail();

            $asset->status = 'Tersedia';
            if ($condition) {
                $asset->condition = $condition;
            }
            $asset->save();

            $loan->update([
                'status' => 'Dikembalikan',
                'actual_return_date' => now()->toDateString(),
                'return_verified_by' => $admin->id,
                'notes' => $notes ?? $loan->notes,
            ]);

            $baNumber = DocumentNumberService::generate('BA');
            $doc = HandoverDocument::create([
                'document_number' => $baNumber,
                'document_type' => 'return',
                'reference_id' => $loan->id,
                'handed_by' => $loan->user_id,
                'received_by' => $admin->id,
                'date' => now()->toDateString(),
                'notes' => "Pengembalian aset {$asset->name} (#{$loan->loan_number}) kondisi: {$condition}",
            ]);

            AuditService::log('asset_loan_returned', $loan, null, ['handover_doc' => $baNumber]);

            return $doc;
        });
    }

    /**
     * Transfer asset mutation (location or PIC)
     */
    public function transferAsset(Asset $asset, array $data, User $admin): HandoverDocument
    {
        return DB::transaction(function () use ($asset, $data, $admin) {
            $lockedAsset = Asset::where('id', $asset->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedAsset->status, ['Rusak', 'Rusak Berat', 'Dalam Perbaikan', 'Menunggu Disposal', 'Disposed', 'Dihapuskan'])) {
                throw new Exception("Aset dengan status '{$lockedAsset->status}' tidak dapat dimutasi.");
            }

            $transferNumber = DocumentNumberService::generate('TRF');
            $transfer = AssetTransfer::create([
                'transfer_number' => $transferNumber,
                'asset_id' => $lockedAsset->id,
                'from_location_id' => $lockedAsset->location_id,
                'to_location_id' => $data['to_location_id'] ?? $lockedAsset->location_id,
                'from_user_id' => $lockedAsset->user_id,
                'to_user_id' => $data['to_user_id'] ?? $lockedAsset->user_id,
                'transfer_date' => $data['transfer_date'] ?? now()->toDateString(),
                'reason' => $data['reason'],
                'created_by' => $admin->id,
            ]);

            $lockedAsset->location_id = $data['to_location_id'] ?? $lockedAsset->location_id;
            $lockedAsset->user_id = $data['to_user_id'] ?? $lockedAsset->user_id;
            if (!empty($data['to_department_id'])) {
                $lockedAsset->department_id = $data['to_department_id'];
            }
            $lockedAsset->save();

            $baNumber = DocumentNumberService::generate('BA');
            $doc = HandoverDocument::create([
                'document_number' => $baNumber,
                'document_type' => 'transfer',
                'reference_id' => $transfer->id,
                'handed_by' => $admin->id,
                'received_by' => $data['to_user_id'] ?? $admin->id,
                'date' => now()->toDateString(),
                'notes' => "Mutasi aset {$lockedAsset->name} (#{$transferNumber})",
            ]);

            AuditService::log('asset_transferred', $lockedAsset, null, ['transfer' => $transferNumber]);

            return $doc;
        });
    }
}
