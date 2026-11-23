<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssetLoanRequest;
use App\Models\Asset;
use App\Models\AssetLoan;
use App\Notifications\GeneralAppNotification;
use App\Services\AssetService;
use App\Services\AuditService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetLoanController extends Controller
{
    public function __construct(protected AssetService $assetService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = AssetLoan::with(['asset.category', 'user', 'department', 'approver', 'handoverBy'])->latest();

        // If staff, show only their own loans
        if ($user->isStaff()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('loan_number', 'like', "%{$search}%")
                  ->orWhereHas('asset', fn($a) => $a->where('name', 'like', "%{$search}%")->orWhere('asset_code', 'like', "%{$search}%"))
                  ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
            });
        }

        $loans = $query->paginate(15)->withQueryString();

        return view('assets.loans.index', compact('loans'));
    }

    public function create(Request $request): View
    {
        $selectedAsset = null;
        if ($request->filled('asset_id')) {
            $selectedAsset = Asset::find($request->asset_id);
        }

        $availableAssets = Asset::where('status', 'Tersedia')->orderBy('name')->get();
        return view('assets.loans.create', compact('availableAssets', 'selectedAsset'));
    }

    public function store(AssetLoanRequest $request): RedirectResponse
    {
        $asset = Asset::findOrFail($request->asset_id);

        try {
            $loan = $this->assetService->requestLoan($asset, $request->validated(), $request->user());

            return redirect()->route('assets.loans.show', $loan->id)
                ->with('success', "Pengajuan peminjaman aset {$asset->name} (#{$loan->loan_number}) berhasil dikirim.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(AssetLoan $loan): View
    {
        $loan->load(['asset.category', 'asset.location', 'user.department', 'approver', 'handoverBy', 'returnVerifiedBy']);
        return view('assets.loans.show', compact('loan'));
    }

    public function approve(Request $request, AssetLoan $loan): RedirectResponse
    {
        if ($loan->status !== 'Diajukan') {
            return back()->with('error', 'Status peminjaman bukan Diajukan.');
        }

        $loan->update([
            'status' => 'Disetujui',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
        ]);

        $loan->user->notify(new GeneralAppNotification(
            'Peminjaman Aset Disetujui',
            "Pengajuan peminjaman {$loan->asset->name} (#{$loan->loan_number}) telah disetujui. Silakan temui petugas gudang untuk serah terima barang.",
            route('assets.loans.show', $loan->id),
            'success'
        ));

        AuditService::log('loan_approved', $loan, null, ['status' => 'Disetujui']);

        return back()->with('success', "Peminjaman #{$loan->loan_number} telah disetujui.");
    }

    public function reject(Request $request, AssetLoan $loan): RedirectResponse
    {
        $request->validate(['notes' => 'required|string']);

        $loan->update([
            'status' => 'Ditolak',
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'notes' => $request->notes,
        ]);

        $loan->user->notify(new GeneralAppNotification(
            'Peminjaman Aset Ditolak',
            "Pengajuan peminjaman #{$loan->loan_number} ditolak. Catatan: {$request->notes}",
            route('assets.loans.show', $loan->id),
            'danger'
        ));

        AuditService::log('loan_rejected', $loan, null, ['status' => 'Ditolak', 'reason' => $request->notes]);

        return back()->with('success', "Peminjaman #{$loan->loan_number} telah ditolak.");
    }

    public function handover(Request $request, AssetLoan $loan): RedirectResponse
    {
        try {
            $doc = $this->assetService->handoverLoan($loan, $request->user());

            return redirect()->route('assets.handovers.show', $doc->id)
                ->with('success', "Serah terima berhasil diproses. Berita Acara #{$doc->document_number} telah dibuat.");
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memproses serah terima: ' . $e->getMessage());
        }
    }

    public function returnProcess(Request $request, AssetLoan $loan): RedirectResponse
    {
        $request->validate([
            'condition' => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'notes' => 'nullable|string',
        ]);

        try {
            $doc = $this->assetService->returnLoan($loan, $request->user(), $request->condition, $request->notes);

            return redirect()->route('assets.handovers.show', $doc->id)
                ->with('success', "Pengembalian aset berhasil diverifikasi. Berita Acara #{$doc->document_number} telah dibuat.");
        } catch (Exception $e) {
            return back()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }
}
