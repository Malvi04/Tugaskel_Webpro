<?php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class StockCardController extends Controller
{
    public function index(Request $request): View
    {
        $items = Item::with(['category', 'unit', 'location'])->orderBy('name')->get();
        $selectedItem = null;
        $movements = collect();

        if ($request->filled('item_id')) {
            $selectedItem = Item::with(['category', 'unit', 'location'])->findOrFail($request->item_id);

            $query = StockMovement::with('user')
                ->where('item_id', $selectedItem->id)
                ->orderBy('created_at', 'asc');

            if ($request->filled('start_date')) {
                $query->whereDate('created_at', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->whereDate('created_at', '<=', $request->end_date);
            }

            $movements = $query->get();
        }

        return view('stock.card.index', compact('items', 'selectedItem', 'movements'));
    }

    public function printPdf(Request $request): Response
    {
        $request->validate(['item_id' => 'required|exists:items,id']);
        $selectedItem = Item::with(['category', 'unit', 'location'])->findOrFail($request->item_id);

        $query = StockMovement::with('user')
            ->where('item_id', $selectedItem->id)
            ->orderBy('created_at', 'asc');

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $movements = $query->get();
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $pdf = Pdf::loadView('stock.card.pdf', compact('selectedItem', 'movements', 'startDate', 'endDate'));
        $safeCode = str_replace(['/', '\\'], '-', $selectedItem->code);
        return $pdf->download("KartuStok-{$safeCode}.pdf");
    }
}
