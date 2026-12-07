<?php

namespace App\Http\Controllers\Audit;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockOpnameRequest;
use App\Models\Category;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockOpname;
use App\Models\StockOpnameLine;
use App\Models\User;
use App\Notifications\GeneralAppNotification;
use App\Services\AuditService;
use App\Services\DocumentNumberService;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class StockOpnameController extends Controller
{
    public function index(Request $request): View
    {
        $query = StockOpname::with(['location', 'category', 'creator', 'approver'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('opname_number', 'like', "%{$search}%")
                  ->orWhere('period_name', 'like', "%{$search}%");
            });
        }

        $opnames = $query->paginate(15)->withQueryString();

        return view('audit.stock_opnames.index', compact('opnames'));
    }

    public function create(): View
    {
        $locations = Location::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $opnameNumber = DocumentNumberService::generate('SOP');

        return view('audit.stock_opnames.create', compact('locations', 'categories', 'opnameNumber'));
    }

    public function store(StockOpnameRequest $request): RedirectResponse
    {
        try {
            $opname = DB::transaction(function () use ($request) {
                $opnameNumber = DocumentNumberService::generate('SOP');

                $so = StockOpname::create([
                    'opname_number' => $opnameNumber,
                    'period_name' => $request->period_name,
                    'start_date' => $request->start_date,
                    'location_id' => $request->location_id,
                    'category_id' => $request->category_id,
                    'status' => 'Draft',
                    'created_by' => $request->user()->id,
                    'notes' => $request->notes,
                ]);

                // Snapshot items based on filter
                $itemQuery = Item::query();
                if ($request->filled('location_id')) {
                    $itemQuery->where('location_id', $request->location_id);
                }
                if ($request->filled('category_id')) {
                    $itemQuery->where('category_id', $request->category_id);
                }

                $items = $itemQuery->get();

                foreach ($items as $item) {
                    StockOpnameLine::create([
                        'stock_opname_id' => $so->id,
                        'item_id' => $item->id,
                        'system_stock' => $item->current_stock,
                        'physical_stock' => $item->current_stock, // default physical = system
                        'difference' => 0,
                        'unit_price' => $item->price,
                        'total_difference_value' => 0,
                    ]);
                }

                AuditService::log('stock_opname_created', $so, null, $so->toArray());

                return $so;
            });

            return redirect()->route('audit.stock-opnames.count', $opname->id)
                ->with('success', "Sesi Stock Opname #{$opname->opname_number} berhasil dibuat. Silakan masukkan hasil perhitungan fisik.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Gagal membuat sesi SO: ' . $e->getMessage());
        }
    }

    public function countForm(StockOpname $stockOpname): View
    {
        $stockOpname->load(['lines.item.unit', 'lines.item.location', 'location', 'category']);
        return view('audit.stock_opnames.count', compact('stockOpname'));
    }

    public function saveCount(Request $request, StockOpname $stockOpname): RedirectResponse
    {
        $request->validate([
            'lines' => ['required', 'array'],
            'lines.*.physical_stock' => ['required', 'numeric', 'min:0'],
            'lines.*.notes' => ['nullable', 'string'],
        ]);

        try {
            DB::transaction(function () use ($request, $stockOpname) {
                foreach ($request->lines as $lineId => $data) {
                    $line = StockOpnameLine::where('id', $lineId)
                        ->where('stock_opname_id', $stockOpname->id)
                        ->firstOrFail();

                    $phys = (float) $data['physical_stock'];
                    $diff = $phys - (float) $line->system_stock;
                    $diffVal = $diff * (float) $line->unit_price;

                    $line->update([
                        'physical_stock' => $phys,
                        'difference' => $diff,
                        'total_difference_value' => $diffVal,
                        'notes' => $data['notes'] ?? null,
                    ]);
                }

                $stockOpname->update(['status' => 'Selesai Hitung']);

                AuditService::log('stock_opname_counted', $stockOpname, null, ['status' => 'Selesai Hitung']);
            });

            return redirect()->route('audit.stock-opnames.show', $stockOpname->id)
                ->with('success', 'Hasil perhitungan fisik berhasil disimpan. Anda dapat memeriksa selisih dan mengajukannya ke Owner.');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal menyimpan hasil hitung: ' . $e->getMessage());
        }
    }

    public function submitApproval(StockOpname $stockOpname): RedirectResponse
    {
        if ($stockOpname->status !== 'Selesai Hitung') {
            return back()->with('error', 'Status SO harus Selesai Hitung sebelum diajukan ke Owner.');
        }

        $stockOpname->update(['status' => 'Menunggu Approval']);

        // Notify Owner
        $owners = User::where('role', 'owner')->get();
        if ($owners->isNotEmpty()) {
            Notification::send($owners, new GeneralAppNotification(
                'Approval Selisih Stock Opname',
                "Sesi Stock Opname #{$stockOpname->opname_number} ({$stockOpname->period_name}) menunggu persetujuan selisih stok dari Anda.",
                route('audit.approvals.index'),
                'warning'
            ));
        }

        AuditService::log('stock_opname_submitted_for_approval', $stockOpname, null, ['status' => 'Menunggu Approval']);

        return back()->with('success', "Stock Opname #{$stockOpname->opname_number} berhasil diajukan ke Owner untuk persetujuan penyesuaian selisih.");
    }

    public function show(StockOpname $stockOpname): View
    {
        $stockOpname->load(['lines.item.unit', 'lines.item.location', 'location', 'category', 'creator', 'approver', 'approvals.user']);
        return view('audit.stock_opnames.show', compact('stockOpname'));
    }

    public function printPdf(StockOpname $stockOpname): Response
    {
        $stockOpname->load(['lines.item.unit', 'lines.item.location', 'location', 'category', 'creator', 'approver']);
        $pdf = Pdf::loadView('audit.stock_opnames.pdf', compact('stockOpname'));
        $safeNumber = str_replace(['/', '\\'], '-', $stockOpname->opname_number);
        return $pdf->download("HasilSO-{$safeNumber}.pdf");
    }
}
