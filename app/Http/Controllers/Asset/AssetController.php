<?php

namespace App\Http\Controllers\Asset;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssetRequest;
use App\Models\Asset;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use App\Services\AssetService;
use App\Services\AuditService;
use App\Services\DocumentNumberService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function __construct(protected AssetService $assetService)
    {
    }

    public function index(Request $request): View
    {
        $query = Asset::with(['category', 'location', 'department', 'pic'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('asset_code', 'like', "%{$search}%")
                  ->orWhere('serial_number', 'like', "%{$search}%")
                  ->orWhere('brand_model', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $assets = $query->paginate(15)->withQueryString();
        $categories = Category::where('type', 'asset')->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        return view('assets.index', compact('assets', 'categories', 'locations', 'departments'));
    }

    public function create(): View
    {
        $categories = Category::where('type', 'asset')->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $assetCode = DocumentNumberService::generate('AST');

        return view('assets.create', compact('categories', 'locations', 'departments', 'users', 'assetCode'));
    }

    public function store(AssetRequest $request): RedirectResponse
    {
        try {
            $asset = $this->assetService->registerAsset(
                $request->validated(),
                $request->file('photo'),
                $request->user()
            );

            return redirect()->route('assets.show', $asset->id)
                ->with('success', "Aset {$asset->name} (#{$asset->asset_code}) berhasil didaftarkan dan QR Code telah dibuat.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Gagal mendaftarkan aset: ' . $e->getMessage());
        }
    }

    public function show(Asset $asset): View
    {
        $asset->load([
            'category', 'location', 'department', 'pic',
            'loans.user', 'transfers.fromLocation', 'transfers.toLocation', 'transfers.creator',
            'damageReports.reporter', 'maintenanceTickets.technician', 'disposalProposals.proposedBy',
        ]);

        return view('assets.show', compact('asset'));
    }

    public function edit(Asset $asset): View
    {
        $categories = Category::where('type', 'asset')->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $users = User::orderBy('name')->get();

        return view('assets.edit', compact('asset', 'categories', 'locations', 'departments', 'users'));
    }

    public function update(AssetRequest $request, Asset $asset): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('assets/photos', 'public');
        }

        $old = $asset->toArray();
        $asset->update($data);

        AuditService::log('asset_updated', $asset, $old, $asset->toArray());

        return redirect()->route('assets.show', $asset->id)->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        if ($asset->loans()->where('status', 'Dipinjam')->exists()) {
            return back()->with('error', 'Aset sedang dipinjam dan tidak dapat dihapus.');
        }

        $old = $asset->toArray();
        $asset->delete();
        AuditService::log('asset_deleted', $asset, $old, null);

        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }

    /**
     * Batch / Single QR Label print view
     */
    public function qrPrint(Request $request): View
    {
        $query = Asset::with(['category', 'location']);

        if ($request->filled('asset_ids')) {
            $ids = is_array($request->asset_ids) ? $request->asset_ids : explode(',', $request->asset_ids);
            $query->whereIn('id', $ids);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $assets = $query->orderBy('asset_code')->get();
        $categories = Category::where('type', 'asset')->orderBy('name')->get();

        return view('assets.qr-print', compact('assets', 'categories'));
    }

    /**
     * Public scan landing page for QR codes
     */
    public function scanPage(string $code): View
    {
        $asset = Asset::with(['category', 'location', 'department', 'pic', 'activeLoan.user'])
            ->where('asset_code', $code)
            ->firstOrFail();

        return view('assets.scan', compact('asset'));
    }
}
