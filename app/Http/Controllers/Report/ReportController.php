<?php

namespace App\Http\Controllers\Report;

use App\Exports\AssetsExport;
use App\Exports\ItemsStockExport;
use App\Exports\MaintenanceCostExport;
use App\Exports\StockMovementsExport;
use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\Category;
use App\Models\Department;
use App\Models\Item;
use App\Models\Location;
use App\Models\MaintenanceTicket;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        $items = Item::orderBy('name')->get();

        // Sample previews for tabs
        $stockItems = Item::with(['category', 'unit', 'location'])->take(10)->get();
        $recentMovements = StockMovement::with(['item.unit', 'user'])->latest()->take(10)->get();
        $recentAssets = Asset::with(['category', 'location', 'department'])->latest()->take(10)->get();
        $recentMaintenance = MaintenanceTicket::with(['asset', 'technician', 'parts'])->latest()->take(10)->get();
        $recentLoans = AssetLoan::with(['asset', 'borrower', 'department'])->latest()->take(10)->get();

        return view('reports.index', compact(
            'categories',
            'locations',
            'departments',
            'items',
            'stockItems',
            'recentMovements',
            'recentAssets',
            'recentMaintenance',
            'recentLoans'
        ));
    }

    public function exportStockPdf(Request $request): Response
    {
        $query = Item::with(['category', 'unit', 'location'])->orderBy('name');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('low_stock_only') && $request->low_stock_only == '1') {
            $query->whereColumn('current_stock', '<=', 'min_stock');
        }

        $items = $query->get();
        $totalStockValue = $items->sum(fn($i) => (float)$i->current_stock * (float)$i->price);

        $pdf = Pdf::loadView('reports.pdf.stock', compact('items', 'totalStockValue'));
        return $pdf->download('Laporan-Saldo-Stok-' . date('YmdHis') . '.pdf');
    }

    public function exportStockExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new ItemsStockExport($request->category_id, $request->location_id),
            'Laporan-Saldo-Stok-' . date('YmdHis') . '.xlsx'
        );
    }

    public function exportMovementsPdf(Request $request): Response
    {
        $query = StockMovement::with(['item.unit', 'user'])->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->item_id);
        }

        $movements = $query->get();

        $pdf = Pdf::loadView('reports.pdf.movements', compact('movements', 'request'));
        return $pdf->download('Laporan-Mutasi-Stok-' . date('YmdHis') . '.pdf');
    }

    public function exportMovementsExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new StockMovementsExport($request->date_from, $request->date_to, $request->item_id),
            'Laporan-Mutasi-Stok-' . date('YmdHis') . '.xlsx'
        );
    }

    public function exportAssetsPdf(Request $request): Response
    {
        $query = Asset::with(['category', 'location', 'department'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $assets = $query->get();
        $totalAssetValue = $assets->sum('acquisition_value');

        $pdf = Pdf::loadView('reports.pdf.assets', compact('assets', 'totalAssetValue', 'request'));
        return $pdf->download('Laporan-Inventaris-Aset-' . date('YmdHis') . '.pdf');
    }

    public function exportAssetsExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new AssetsExport($request->status, $request->category_id),
            'Laporan-Inventaris-Aset-' . date('YmdHis') . '.xlsx'
        );
    }

    public function exportMaintenancePdf(Request $request): Response
    {
        $query = MaintenanceTicket::with(['asset', 'technician', 'parts.item'])->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $tickets = $query->get();
        $totalCost = $tickets->sum(function ($t) {
            return (float)$t->cost + (float)$t->parts->sum('total_price');
        });

        $pdf = Pdf::loadView('reports.pdf.maintenance', compact('tickets', 'totalCost', 'request'));
        return $pdf->download('Laporan-Biaya-Maintenance-' . date('YmdHis') . '.pdf');
    }

    public function exportMaintenanceExcel(Request $request): BinaryFileResponse
    {
        return Excel::download(
            new MaintenanceCostExport($request->date_from, $request->date_to),
            'Laporan-Biaya-Maintenance-' . date('YmdHis') . '.xlsx'
        );
    }

    public function exportLoansPdf(Request $request): Response
    {
        $query = AssetLoan::with(['asset', 'borrower', 'department'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $loans = $query->get();

        $pdf = Pdf::loadView('reports.pdf.loans', compact('loans', 'request'));
        return $pdf->download('Laporan-Peminjaman-Aset-' . date('YmdHis') . '.pdf');
    }
}
