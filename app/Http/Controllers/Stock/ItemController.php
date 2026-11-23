<?php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemRequestForm;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\Unit;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function index(Request $request): View
    {
        $query = Item::with(['category', 'unit', 'location'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('current_stock', '<=', 'min_stock');
        }

        $items = $query->paginate(15)->withQueryString();
        $categories = Category::where('type', 'item')->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view('stock.items.index', compact('items', 'categories', 'locations', 'units'));
    }

    public function create(): View
    {
        $categories = Category::where('type', 'item')->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('stock.items.create', compact('categories', 'units', 'locations'));
    }

    public function store(ItemRequestForm $request): RedirectResponse
    {
        $item = Item::create($request->validated());
        AuditService::log('item_created', $item, null, $item->toArray());

        return redirect()->route('stock.items.index')->with('success', 'Barang berhasil ditambahkan ke katalog.');
    }

    public function edit(Item $item): View
    {
        $categories = Category::where('type', 'item')->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('stock.items.edit', compact('item', 'categories', 'units', 'locations'));
    }

    public function update(ItemRequestForm $request, Item $item): RedirectResponse
    {
        $old = $item->toArray();
        $item->update($request->validated());
        AuditService::log('item_updated', $item, $old, $item->toArray());

        return redirect()->route('stock.items.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item): RedirectResponse
    {
        if ($item->stockMovements()->exists()) {
            return back()->with('error', 'Barang tidak dapat dihapus karena sudah memiliki riwayat mutasi stok.');
        }

        $old = $item->toArray();
        $item->delete();
        AuditService::log('item_deleted', $item, $old, null);

        return redirect()->route('stock.items.index')->with('success', 'Barang berhasil dihapus.');
    }
}
