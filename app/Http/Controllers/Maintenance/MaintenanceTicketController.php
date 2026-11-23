<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Http\Requests\MaintenanceTicketRequest;
use App\Models\Asset;
use App\Models\Item;
use App\Models\MaintenancePart;
use App\Models\MaintenanceTicket;
use App\Models\User;
use App\Services\AuditService;
use App\Services\StockService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MaintenanceTicketController extends Controller
{
    public function __construct(protected StockService $stockService)
    {
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $query = MaintenanceTicket::with(['asset.category', 'technician', 'damageReport'])->latest();

        // If technician, filter to their assigned tickets or unassigned
        if ($user->isTechnician()) {
            $query->where(function ($q) use ($user) {
                $q->where('technician_id', $user->id)
                  ->orWhereNull('technician_id');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhereHas('asset', fn($a) => $a->where('name', 'like', "%{$search}%")->orWhere('asset_code', 'like', "%{$search}%"));
            });
        }

        $tickets = $query->paginate(15)->withQueryString();

        return view('maintenance.tickets.index', compact('tickets'));
    }

    public function show(MaintenanceTicket $ticket): View
    {
        $ticket->load(['asset.category', 'asset.location', 'technician', 'damageReport.reporter', 'parts.item.unit', 'outbound']);
        return view('maintenance.tickets.show', compact('ticket'));
    }

    public function edit(MaintenanceTicket $ticket): View
    {
        $ticket->load(['asset', 'technician', 'parts.item']);
        $technicians = User::whereIn('role', ['technician', 'admin'])->orderBy('name')->get();
        $items = Item::with('unit')->where('current_stock', '>', 0)->orderBy('name')->get();

        return view('maintenance.tickets.edit', compact('ticket', 'technicians', 'items'));
    }

    public function update(MaintenanceTicketRequest $request, MaintenanceTicket $ticket): RedirectResponse
    {
        try {
            DB::transaction(function () use ($request, $ticket) {
                $data = $request->validated();
                $newStatus = $data['status'];
                $asset = Asset::where('id', $ticket->asset_id)->lockForUpdate()->firstOrFail();

                // Update asset status based on maintenance ticket status
                if ($newStatus === 'Dalam Perbaikan') {
                    $asset->status = 'Dalam Perbaikan';
                    $asset->save();
                } elseif ($newStatus === 'Selesai') {
                    $asset->status = 'Tersedia';
                    $asset->condition = 'Baik';
                    $asset->save();
                } elseif ($newStatus === 'Tidak Dapat Diperbaiki') {
                    $asset->status = 'Rusak';
                    $asset->condition = 'Rusak Berat';
                    $asset->save();
                }

                // If parts were used and submitted, record them and deduct from stock!
                $partsData = $request->input('parts', []);
                $outboundItems = [];
                $partsCost = 0;

                if (!empty($partsData)) {
                    foreach ($partsData as $p) {
                        $item = Item::findOrFail($p['item_id']);
                        $qty = (float) $p['quantity'];
                        $unitPrice = (float) $item->price;
                        $subtotal = $qty * $unitPrice;
                        $partsCost += $subtotal;

                        MaintenancePart::create([
                            'maintenance_ticket_id' => $ticket->id,
                            'item_id' => $item->id,
                            'quantity' => $qty,
                            'unit_price' => $unitPrice,
                            'subtotal' => $subtotal,
                        ]);

                        $outboundItems[] = [
                            'item_id' => $item->id,
                            'quantity' => $qty,
                            'notes' => "Suku cadang untuk Tiket Perbaikan #{$ticket->ticket_number} (Aset: {$asset->name})",
                        ];
                    }

                    // Create Outbound stock transaction tied to this maintenance ticket
                    $this->stockService->recordOutbound([
                        'maintenance_ticket_id' => $ticket->id,
                        'recipient_id' => $request->user()->id,
                        'date' => now()->toDateString(),
                        'notes' => "Pemakaian suku cadang perbaikan aset {$asset->name} (#{$ticket->ticket_number})",
                    ], $outboundItems, $request->user());
                }

                // Update ticket fields
                $totalCost = (float) ($data['total_cost'] ?? 0) + $partsCost;

                $ticket->update([
                    'technician_id' => $data['technician_id'] ?? $ticket->technician_id ?? $request->user()->id,
                    'diagnosis' => $data['diagnosis'] ?? $ticket->diagnosis,
                    'action_taken' => $data['action_taken'] ?? $ticket->action_taken,
                    'status' => $newStatus,
                    'start_date' => $data['start_date'] ?? $ticket->start_date ?? now()->toDateString(),
                    'end_date' => ($newStatus === 'Selesai' || $newStatus === 'Tidak Dapat Diperbaiki') ? ($data['end_date'] ?? now()->toDateString()) : $ticket->end_date,
                    'total_cost' => $totalCost,
                    'disposal_recommended' => $request->boolean('disposal_recommended'),
                    'disposal_reason' => $data['disposal_reason'] ?? $ticket->disposal_reason,
                ]);

                // Update parent damage report status if resolved
                if ($ticket->damageReport) {
                    if ($newStatus === 'Selesai') {
                        $ticket->damageReport->update(['status' => 'Selesai']);
                    } else {
                        $ticket->damageReport->update(['status' => 'Diproses']);
                    }
                }

                AuditService::log('maintenance_ticket_updated', $ticket, null, $ticket->toArray());
            });

            return redirect()->route('maintenance.tickets.show', $ticket->id)
                ->with('success', "Tiket perbaikan #{$ticket->ticket_number} berhasil diperbarui.");
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui tiket: ' . $e->getMessage());
        }
    }
}
