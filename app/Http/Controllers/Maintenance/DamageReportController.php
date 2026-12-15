<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Http\Requests\DamageReportRequest;
use App\Models\Asset;
use App\Models\DamageReport;
use App\Models\MaintenanceTicket;
use App\Notifications\GeneralAppNotification;
use App\Services\AuditService;
use App\Services\DocumentNumberService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DamageReportController extends Controller
{
    public function index(Request $request): View
    {
        $query = DamageReport::with(['asset.category', 'reporter', 'maintenanceTicket'])->latest();

        if ($request->filled('urgency')) {
            $query->where('urgency', $request->urgency);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('report_number', 'like', "%{$search}%")
                  ->orWhereHas('asset', fn($a) => $a->where('name', 'like', "%{$search}%")->orWhere('asset_code', 'like', "%{$search}%"));
            });
        }

        $reports = $query->paginate(15)->withQueryString();

        return view('maintenance.damage_reports.index', compact('reports'));
    }

    public function create(Request $request): View
    {
        $selectedAsset = null;
        if ($request->filled('asset_id')) {
            $selectedAsset = Asset::find($request->asset_id);
        }

        $assets = Asset::whereNotIn('status', ['Disposed', 'Dihapuskan'])->orderBy('name')->get();
        return view('maintenance.damage_reports.create', compact('assets', 'selectedAsset'));
    }

    public function store(DamageReportRequest $request): RedirectResponse
    {
        try {
            $report = DB::transaction(function () use ($request) {
                $asset = Asset::where('id', $request->asset_id)->lockForUpdate()->firstOrFail();

                // Update asset status to Rusak
                $asset->status = 'Rusak';
                if ($request->urgency === 'Tinggi') {
                    $asset->condition = 'Rusak Berat';
                } else {
                    $asset->condition = 'Rusak Ringan';
                }
                $asset->save();

                $photoPath = null;
                if ($request->hasFile('photo')) {
                    $photoPath = $request->file('photo')->store('maintenance/damage_photos', 'public');
                }

                $reportNumber = DocumentNumberService::generate('DMG');
                $damageReport = DamageReport::create([
                    'report_number' => $reportNumber,
                    'asset_id' => $asset->id,
                    'reported_by' => $request->user()->id,
                    'report_date' => $request->report_date,
                    'urgency' => $request->urgency,
                    'description' => $request->description,
                    'photo_path' => $photoPath,
                    'status' => 'Dilaporkan',
                ]);

                // Create initial Maintenance Ticket
                $ticketNumber = DocumentNumberService::generate('MTC');
                MaintenanceTicket::create([
                    'ticket_number' => $ticketNumber,
                    'damage_report_id' => $damageReport->id,
                    'asset_id' => $asset->id,
                    'status' => 'Dilaporkan',
                ]);

                AuditService::log('damage_reported', $damageReport, null, $damageReport->toArray());

                return $damageReport;
            });

            return redirect()->route('maintenance.damage-reports.show', $report->id)
                ->with('success', "Laporan kerusakan aset #{$report->report_number} berhasil dicatat. Status aset kini Rusak.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Gagal melaporkan kerusakan: ' . $e->getMessage());
        }
    }

    public function show(DamageReport $damageReport): View
    {
        $damageReport->load(['asset.category', 'asset.location', 'reporter', 'maintenanceTicket.technician']);
        return view('maintenance.damage_reports.show', compact('damageReport'));
    }
}
