<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Http\Requests\LocationRequest;
use App\Models\Location;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Location::withCount(['items', 'assets'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('building', 'like', "%{$search}%")
                  ->orWhere('rack', 'like', "%{$search}%");
            });
        }

        $locations = $query->paginate(10)->withQueryString();
        return view('master.locations.index', compact('locations'));
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        $loc = Location::create($request->validated());
        AuditService::log('location_created', $loc, null, $loc->toArray());
        return back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function update(LocationRequest $request, Location $location): RedirectResponse
    {
        $old = $location->toArray();
        $location->update($request->validated());
        AuditService::log('location_updated', $location, $old, $location->toArray());
        return back()->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        $old = $location->toArray();
        $location->delete();
        AuditService::log('location_deleted', $location, $old, null);
        return back()->with('success', 'Lokasi berhasil dihapus.');
    }
}
