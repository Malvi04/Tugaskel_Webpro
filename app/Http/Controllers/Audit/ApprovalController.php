<?php

namespace App\Http\Controllers\Audit;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApprovalActionRequest;
use App\Models\Approval;
use App\Models\DisposalProposal;
use App\Models\StockOpname;
use App\Models\User;
use App\Notifications\GeneralAppNotification;
use App\Services\AuditService;
use App\Services\StockService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function index(Request $request): View
    {
        $pendingOpnames = StockOpname::with(['lines.item.unit', 'creator', 'location', 'category'])
            ->where('status', 'Menunggu Approval')
            ->latest()
            ->get();

        $pendingDisposals = DisposalProposal::with(['asset.category', 'asset.location', 'proposedBy'])
            ->where('status', 'Diajukan')
            ->latest()
            ->get();

        $recentApprovals = Approval::with(['user', 'approvable'])
            ->latest()
            ->take(20)
            ->get();

        return view('audit.approvals.index', compact('pendingOpnames', 'pendingDisposals', 'recentApprovals'));
    }

    public function approveStockOpname(
        ApprovalActionRequest $request,
        StockOpname $stockOpname,
        StockService $stockService
    ): RedirectResponse {
        if ($stockOpname->status !== 'Menunggu Approval') {
            return back()->with('error', 'Status SO bukan dalam antrean persetujuan.');
        }

        try {
            DB::transaction(function () use ($request, $stockOpname, $stockService) {
                $user = $request->user();
                $action = $request->action; // 'approve' or 'reject'
                $notes = $request->notes;

                if ($action === 'approve') {
                    // Execute stock adjustments for lines with variance
                    $stockOpname->load('lines.item');
                    foreach ($stockOpname->lines as $line) {
                        if ((float) $line->difference != 0) {
                            $stockService->adjustStock(
                                $line->item,
                                (float) $line->physical_stock,
                                $stockOpname->opname_number,
                                $user,
                                $line->notes ?: $notes
                            );
                        }
                    }

                    $stockOpname->update([
                        'status' => 'Disetujui',
                        'approved_by' => $user->id,
                        'approved_at' => now(),
                        'approval_notes' => $notes,
                    ]);

                    $actionLabel = 'Disetujui';
                } else {
                    $stockOpname->update([
                        'status' => 'Ditolak',
                        'approved_by' => $user->id,
                        'approved_at' => now(),
                        'approval_notes' => $notes,
                    ]);

                    $actionLabel = 'Ditolak';
                }

                $dbAction = $action === 'approve' ? 'approved' : 'rejected';

                // Create Approval record
                Approval::create([
                    'approvable_type' => StockOpname::class,
                    'approvable_id' => $stockOpname->id,
                    'user_id' => $user->id,
                    'action' => $dbAction,
                    'notes' => $notes,
                ]);

                AuditService::log("stock_opname_{$action}d", $stockOpname, null, [
                    'status' => $stockOpname->status,
                    'notes' => $notes,
                ]);

                // Notify creator
                if ($stockOpname->creator) {
                    $stockOpname->creator->notify(new GeneralAppNotification(
                        "Stock Opname {$actionLabel}",
                        "Sesi Stock Opname #{$stockOpname->opname_number} telah {$actionLabel} oleh Owner." . ($notes ? " Catatan: {$notes}" : ''),
                        route('audit.stock-opnames.show', $stockOpname->id),
                        $action === 'approve' ? 'success' : 'danger'
                    ));
                }
            });

            $statusText = $request->action === 'approve' ? 'disetujui dan stok telah disesuaikan secara otomatis' : 'ditolak';
            return back()->with('success', "Stock Opname #{$stockOpname->opname_number} berhasil {$statusText}.");
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memproses persetujuan SO: ' . $e->getMessage());
        }
    }

    public function approveDisposal(
        ApprovalActionRequest $request,
        DisposalProposal $disposalProposal
    ): RedirectResponse {
        if ($disposalProposal->status !== 'Diajukan') {
            return back()->with('error', 'Proposal ini bukan dalam status menunggu persetujuan.');
        }

        try {
            DB::transaction(function () use ($request, $disposalProposal) {
                $user = $request->user();
                $action = $request->action;
                $notes = $request->notes;

                if ($action === 'approve') {
                    $disposalProposal->update([
                        'status' => 'Disetujui',
                        'approved_by' => $user->id,
                        'approved_at' => now(),
                        'executed_at' => now(),
                    ]);

                    // Update asset status to 'Dihapuskan'
                    $disposalProposal->asset->update([
                        'status' => 'Dihapuskan',
                    ]);

                    $actionLabel = 'Disetujui';
                } else {
                    $disposalProposal->update([
                        'status' => 'Ditolak',
                        'approved_by' => $user->id,
                        'approved_at' => now(),
                        'rejection_notes' => $notes,
                    ]);

                    if ($disposalProposal->asset && $disposalProposal->asset->status === 'Menunggu Disposal') {
                        $restoredStatus = $disposalProposal->asset->condition === 'Rusak Berat' ? 'Rusak Berat' : 'Tersedia';
                        $disposalProposal->asset->update(['status' => $restoredStatus]);
                    }

                    $actionLabel = 'Ditolak';
                }

                $dbAction = $action === 'approve' ? 'approved' : 'rejected';

                // Create Approval record
                Approval::create([
                    'approvable_type' => DisposalProposal::class,
                    'approvable_id' => $disposalProposal->id,
                    'user_id' => $user->id,
                    'action' => $dbAction,
                    'notes' => $notes,
                ]);

                AuditService::log("disposal_proposal_{$action}d", $disposalProposal, null, [
                    'status' => $disposalProposal->status,
                    'notes' => $notes,
                ]);

                // Notify proposed_by user
                if ($disposalProposal->proposedBy) {
                    $disposalProposal->proposedBy->notify(new GeneralAppNotification(
                        "Proposal Penghapusan {$actionLabel}",
                        "Proposal #{$disposalProposal->proposal_number} untuk aset {$disposalProposal->asset->asset_code} telah {$actionLabel} oleh Owner." . ($notes ? " Catatan: {$notes}" : ''),
                        route('maintenance.disposals.show', $disposalProposal->id),
                        $action === 'approve' ? 'success' : 'danger'
                    ));
                }
            });

            $statusText = $request->action === 'approve' ? 'disetujui dan status aset telah diubah menjadi Dihapuskan' : 'ditolak';
            return back()->with('success', "Proposal Penghapusan #{$disposalProposal->proposal_number} berhasil {$statusText}.");
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memproses persetujuan penghapusan: ' . $e->getMessage());
        }
    }
}
