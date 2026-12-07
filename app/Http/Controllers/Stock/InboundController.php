<?php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Http\Requests\InboundRequest;
use App\Models\Inbound;
use App\Models\Item;
use App\Models\Location;
use App\Models\Supplier;
use App\Services\DocumentNumberService;
use App\Services\StockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class InboundController extends Controller
{
    public function __construct(protected StockService $stockService)
    {
    }

    public function index(Request $request): View
    {
        $query = Inbound::with(['supplier', 'user', 'items.item'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('document_number', 'like', "%{$search}%")
                  ->orWhereHas('supplier', fn($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $inbounds = $query->paginate(15)->withQueryString();
        $suppliers = Supplier::orderBy('name')->get();

        return view('stock.inbounds.index', compact('inbounds', 'suppliers'));
    }

    public function create(): View
    {
        $suppliers = Supplier::orderBy('name')->get();
        $items = Item::with(['unit', 'location'])->orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $docNumber = DocumentNumberService::generate('INB');

        return view('stock.inbounds.create', compact('suppliers', 'items', 'locations', 'docNumber'));
    }

    public function store(InboundRequest $request): RedirectResponse
    {
        try {
            $inbound = $this->stockService->recordInbound(
                $request->only(['document_number', 'supplier_id', 'date', 'notes']),
                $request->input('items', []),
                $request->user()
            );

            return redirect()->route('stock.inbounds.show', $inbound->id)
                ->with('success', "Penerimaan barang berhasil dicatat (#{$inbound->document_number}) dan saldo stok telah diperbarui.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Gagal memproses barang masuk: ' . $e->getMessage());
        }
    }

    public function show(Inbound $inbound): View
    {
        $inbound->load(['supplier', 'user', 'items.item.unit', 'items.location']);
        return view('stock.inbounds.show', compact('inbound'));
    }

    public function printPdf(Inbound $inbound): Response
    {
        $inbound->load(['supplier', 'user', 'items.item.unit', 'items.location']);
        $pdf = Pdf::loadView('stock.inbounds.pdf', compact('inbound'));
        $safeNumber = str_replace(['/', '\\'], '-', $inbound->document_number);
        return $pdf->download("Inbound-{$safeNumber}.pdf");
    }
}
