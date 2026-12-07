<?php

namespace App\Http\Controllers\Stock;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Outbound;
use App\Models\User;
use App\Services\DocumentNumberService;
use App\Services\StockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class OutboundController extends Controller
{
    public function __construct(protected StockService $stockService)
    {
    }

    public function index(Request $request): View
    {
        $query = Outbound::with(['user', 'recipient', 'itemRequest', 'items.item.unit'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('document_number', 'like', "%{$search}%")
                  ->orWhereHas('recipient', fn($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('date', [$request->start_date, $request->end_date]);
        }

        $outbounds = $query->paginate(15)->withQueryString();

        return view('stock.outbounds.index', compact('outbounds'));
    }

    public function create(): View
    {
        $items = Item::with('unit')->where('current_stock', '>', 0)->orderBy('name')->get();
        $users = User::orderBy('name')->get();
        $docNumber = DocumentNumberService::generate('OUT');

        return view('stock.outbounds.create', compact('items', 'users', 'docNumber'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'recipient_id' => ['required', 'exists:users,id'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
        ]);

        try {
            $outbound = $this->stockService->recordOutbound(
                $request->only(['recipient_id', 'date', 'notes']),
                $request->input('items', []),
                $request->user()
            );

            return redirect()->route('stock.outbounds.show', $outbound->id)
                ->with('success', "Barang keluar berhasil dicatat (#{$outbound->document_number}) dan stok otomatis berkurang.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Gagal memproses barang keluar: ' . $e->getMessage());
        }
    }

    public function show(Outbound $outbound): View
    {
        $outbound->load(['user', 'recipient', 'itemRequest', 'items.item.unit', 'items.item.location']);
        return view('stock.outbounds.show', compact('outbound'));
    }

    public function printPdf(Outbound $outbound): Response
    {
        $outbound->load(['user', 'recipient', 'itemRequest', 'items.item.unit', 'items.item.location']);
        $pdf = Pdf::loadView('stock.outbounds.pdf', compact('outbound'));
        $safeNumber = str_replace(['/', '\\'], '-', $outbound->document_number);
        return $pdf->download("SuratJalan-{$safeNumber}.pdf");
    }
}
