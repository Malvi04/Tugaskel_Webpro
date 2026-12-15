<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssetTransferRequest;
use App\Models\Asset;
use App\Models\AssetTransfer;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use App\Services\AssetService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetTransferController extends Controller
{
    public function __construct(protected AssetService $assetService)
    {
    }

    public function index(Request $request): View
    {
        $query = AssetTransfer::with([
            'asset.category', 'fromLocation', 'toLocation', 'fromUser', 'toUser', 'creator'
        ])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('transfer_number', 'like', "%{$search}%")
                  ->orWhereHas('asset', fn($a) => $a->where('name', 'like', "%{$search}%")->orWhere('asset_code', 'like', "%{$search}%"));
            });
        }

        $transfers = $query->paginate(15)->withQueryString();

        return view('assets.transfers.index', compact('transfers'));
    }

    public function create(Request $request): View
    {
        $selectedAsset = null;
        if ($request->filled('asset_id')) {
            $selectedAsset = Asset::find($request->asset_id);
        }

        $assets = Asset::whereNotIn('status', ['Rusak', 'Rusak Berat', 'Dalam Perbaikan', 'Menunggu Disposal', 'Disposed', 'Dihapuskan'])->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('assets.transfers.create', compact('assets', 'selectedAsset', 'locations', 'departments', 'users'));
    }

    public function store(AssetTransferRequest $request): RedirectResponse
    {
        $asset = Asset::findOrFail($request->asset_id);

        try {
            $doc = $this->assetService->transferAsset($asset, $request->validated(), $request->user());

            return redirect()->route('assets.handovers.show', $doc->id)
                ->with('success', "Mutasi aset {$asset->name} berhasil dicatat. Berita Acara #{$doc->document_number} telah dibuat.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
