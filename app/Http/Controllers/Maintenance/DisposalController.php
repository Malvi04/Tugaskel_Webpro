<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Http\Requests\DisposalProposalRequest;
use App\Models\Asset;
use App\Models\DisposalProposal;
use App\Models\User;
use App\Notifications\GeneralAppNotification;
use App\Services\AuditService;
use App\Services\DocumentNumberService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class DisposalController extends Controller
{
    public function index(Request $request): View
    {
        $query = DisposalProposal::with(['asset.category', 'proposedBy', 'approvedBy'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('proposal_number', 'like', "%{$search}%")
                  ->orWhereHas('asset', fn($a) => $a->where('name', 'like', "%{$search}%")->orWhere('asset_code', 'like', "%{$search}%"));
            });
        }

        $proposals = $query->paginate(15)->withQueryString();

        return view('maintenance.disposals.index', compact('proposals'));
    }

    public function create(Request $request): View
    {
        $selectedAsset = null;
        if ($request->filled('asset_id')) {
            $selectedAsset = Asset::find($request->asset_id);
        }

        $assets = Asset::whereNotIn('status', ['Disposed', 'Dihapuskan', 'Menunggu Disposal'])->orderBy('name')->get();
        $proposalNumber = DocumentNumberService::generate('DSP');

        return view('maintenance.disposals.create', compact('assets', 'selectedAsset', 'proposalNumber'));
    }

    public function store(DisposalProposalRequest $request): RedirectResponse
    {
        try {
            $proposal = DB::transaction(function () use ($request) {
                $asset = Asset::where('id', $request->asset_id)->lockForUpdate()->firstOrFail();

                // Update asset status to Menunggu Disposal
                $asset->status = 'Menunggu Disposal';
                $asset->save();

                $proposalNumber = DocumentNumberService::generate('DSP');

                $disposal = DisposalProposal::create([
                    'proposal_number' => $proposalNumber,
                    'asset_id' => $asset->id,
                    'proposed_by' => $request->user()->id,
                    'disposal_method' => $request->disposal_method,
                    'estimated_residual_value' => $request->estimated_residual_value,
                    'repair_cost_estimate' => $request->repair_cost_estimate ?? 0,
                    'asset_value' => $asset->acquisition_value,
                    'reason' => $request->reason,
                    'technician_recommendation' => $request->technician_recommendation,
                    'status' => 'Diajukan',
                ]);

                // Notify Owner for approval queue
                $owners = User::where('role', 'owner')->get();
                if ($owners->isNotEmpty()) {
                    Notification::send($owners, new GeneralAppNotification(
                        'Usulan Disposal Aset Baru',
                        "Terdapat usulan penghapusan aset {$asset->name} (#{$proposalNumber}) yang memerlukan persetujuan Anda.",
                        route('audit.approvals.index'),
                        'warning'
                    ));
                }

                AuditService::log('disposal_proposed', $disposal, null, $disposal->toArray());

                return $disposal;
            });

            return redirect()->route('maintenance.disposals.show', $proposal->id)
                ->with('success', "Usulan disposal #{$proposal->proposal_number} berhasil diajukan dan diteruskan ke antrean approval Owner.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Gagal mengajukan usulan disposal: ' . $e->getMessage());
        }
    }

    public function show(DisposalProposal $disposal): View
    {
        $disposal->load(['asset.category', 'asset.location', 'proposedBy', 'approvedBy', 'approvals.user']);
        return view('maintenance.disposals.show', compact('disposal'));
    }
}
