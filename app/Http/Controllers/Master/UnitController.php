<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\UnitRequest;
use App\Models\Unit;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitController extends Controller
{
    public function index(Request $request): View
    {
        $query = Unit::withCount('items')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
        }

        $units = $query->paginate(10)->withQueryString();
        return view('master.units.index', compact('units'));
    }

    public function store(UnitRequest $request): RedirectResponse
    {
        $unit = Unit::create($request->validated());
        AuditService::log('unit_created', $unit, null, $unit->toArray());
        return back()->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function update(UnitRequest $request, Unit $unit): RedirectResponse
    {
        $old = $unit->toArray();
        $unit->update($request->validated());
        AuditService::log('unit_updated', $unit, $old, $unit->toArray());
        return back()->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $old = $unit->toArray();
        $unit->delete();
        AuditService::log('unit_deleted', $unit, $old, null);
        return back()->with('success', 'Satuan berhasil dihapus.');
    }
}
