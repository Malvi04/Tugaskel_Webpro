<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetLoan;
use App\Models\DamageReport;
use App\Models\DisposalProposal;
use App\Models\Inbound;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\MaintenanceTicket;
use App\Models\Outbound;
use App\Models\StockOpname;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Common & Role-specific data
        $lowStockItems = Item::whereColumn('current_stock', '<=', 'min_stock')->take(5)->get();
        $lowStockCount = Item::whereColumn('current_stock', '<=', 'min_stock')->count();

        // 1. Admin Gudang & Owner Metrics
        $totalItemsCount = Item::count();
        $totalStockValue = (float) Item::sum(DB::raw('current_stock * price'));
        $totalAssetsCount = Asset::where('status', '!=', 'Dihapuskan')->count();
        $totalAssetValue = Asset::where('status', '!=', 'Dihapuskan')->sum('acquisition_value');
        $activeLoansCount = AssetLoan::where('status', 'Dipinjam')->count();
        $pendingRequestsCount = ItemRequest::whereIn('status', ['pending', 'Diajukan'])->count();

        // 2. Technician Metrics
        $openDamageReportsCount = DamageReport::where('status', 'Dilaporkan')->count();
        $activeTicketsCount = MaintenanceTicket::whereIn('status', ['Dilaporkan', 'Diagnosa', 'Dalam Perbaikan'])->count();
        $myActiveTickets = $user->isTechnician() 
            ? MaintenanceTicket::with('asset')->where('technician_id', $user->id)->whereIn('status', ['Dilaporkan', 'Diagnosa', 'Dalam Perbaikan'])->take(5)->get()
            : collect();

        // 3. Owner Approval Metrics
        $pendingSOApprovals = StockOpname::where('status', 'Menunggu Approval')->count();
        $pendingDisposalApprovals = DisposalProposal::where('status', 'Diajukan')->count();
        $totalPendingApprovals = $pendingSOApprovals + $pendingDisposalApprovals;

        // 4. Staff Metrics
        $myRequests = $user->isStaff()
            ? ItemRequest::where('user_id', $user->id)->latest()->take(5)->get()
            : collect();
        $myLoans = $user->isStaff()
            ? AssetLoan::with('asset')->where('user_id', $user->id)->whereIn('status', ['Diajukan', 'Disetujui', 'Dipinjam'])->latest()->take(5)->get()
            : collect();

        // 5. Chart Data: Asset Status Distribution
        $assetStatusCounts = Asset::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $assetChartLabels = ['Tersedia', 'Dipinjam', 'Dalam Perbaikan', 'Rusak Berat', 'Dihapuskan'];
        $assetChartData = [];
        foreach ($assetChartLabels as $lbl) {
            $assetChartData[] = $assetStatusCounts[$lbl] ?? 0;
        }

        // 6. Chart Data: Monthly Inbounds vs Outbounds (Last 6 Months)
        $months = [];
        $inboundData = [];
        $outboundData = [];

        $startDate = now()->subMonths(5)->startOfMonth()->toDateString();
        $endDate = now()->endOfMonth()->toDateString();
        $monthExpr = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', date)"
            : "DATE_FORMAT(date, '%Y-%m')";

        $inboundCounts = Inbound::selectRaw("{$monthExpr} as ym, COUNT(*) as total")
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $outboundCounts = Outbound::selectRaw("{$monthExpr} as ym, COUNT(*) as total")
            ->whereBetween('date', [$startDate, $endDate])
            ->groupBy('ym')
            ->pluck('total', 'ym');

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $ym = $date->format('Y-m');
            $months[] = $date->translatedFormat('M Y');
            $inboundData[] = (int) ($inboundCounts[$ym] ?? 0);
            $outboundData[] = (int) ($outboundCounts[$ym] ?? 0);
        }

        // 7. Recent Activities
        $recentInbounds = Inbound::with(['supplier', 'user'])->latest()->take(5)->get();
        $recentOutbounds = Outbound::with(['recipient', 'user'])->latest()->take(5)->get();

        return view('dashboard.index', compact(
            'user',
            'lowStockItems',
            'lowStockCount',
            'totalItemsCount',
            'totalStockValue',
            'totalAssetsCount',
            'totalAssetValue',
            'activeLoansCount',
            'pendingRequestsCount',
            'openDamageReportsCount',
            'activeTicketsCount',
            'myActiveTickets',
            'pendingSOApprovals',
            'pendingDisposalApprovals',
            'totalPendingApprovals',
            'myRequests',
            'myLoans',
            'assetChartLabels',
            'assetChartData',
            'months',
            'inboundData',
            'outboundData',
            'recentInbounds',
            'recentOutbounds'
        ));
    }
}
