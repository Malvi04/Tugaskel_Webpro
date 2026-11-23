<?php

namespace App\Services;

use App\Models\Inbound;
use App\Models\InboundItem;
use App\Models\Item;
use App\Models\ItemRequest;
use App\Models\MaintenanceTicket;
use App\Models\Outbound;
use App\Models\OutboundItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Notifications\LowStockAlertNotification;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class StockService
{
    /**
     * Record inbound stock
     */
    public function recordInbound(array $data, array $itemsData, User $user): Inbound
    {
        return DB::transaction(function () use ($data, $itemsData, $user) {
            $docNumber = $data['document_number'] ?? DocumentNumberService::generate('INB');

            $inbound = Inbound::create([
                'document_number' => $docNumber,
                'supplier_id' => $data['supplier_id'],
                'user_id' => $user->id,
                'date' => $data['date'] ?? now()->toDateString(),
                'total_amount' => 0,
                'notes' => $data['notes'] ?? null,
            ]);

            $totalAmount = 0;

            foreach ($itemsData as $row) {
                $qty = (float) $row['quantity'];
                $price = (float) ($row['unit_price'] ?? 0);
                $subtotal = $qty * $price;
                $totalAmount += $subtotal;

                InboundItem::create([
                    'inbound_id' => $inbound->id,
                    'item_id' => $row['item_id'],
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'subtotal' => $subtotal,
                    'location_id' => $row['location_id'] ?? null,
                ]);

                // Row-lock item
                $item = Item::where('id', $row['item_id'])->lockForUpdate()->firstOrFail();
                $balanceBefore = (float) $item->current_stock;
                $balanceAfter = $balanceBefore + $qty;

                $item->current_stock = $balanceAfter;
                if ($price > 0) {
                    $item->price = $price;
                }
                if (!empty($row['location_id'])) {
                    $item->location_id = $row['location_id'];
                }
                $item->save();

                // Create stock movement
                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $user->id,
                    'reference_type' => Inbound::class,
                    'reference_id' => $inbound->id,
                    'type' => 'in',
                    'quantity' => $qty,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'notes' => "Inbound #{$docNumber}" . ($inbound->notes ? " - {$inbound->notes}" : ''),
                ]);
            }

            $inbound->update(['total_amount' => $totalAmount]);

            AuditService::log('inbound_created', $inbound, null, $inbound->toArray());

            return $inbound;
        });
    }

    /**
     * Record outbound stock (e.g. from approved ItemRequest or Maintenance Ticket)
     */
    public function recordOutbound(array $data, array $itemsData, User $user): Outbound
    {
        return DB::transaction(function () use ($data, $itemsData, $user) {
            $docNumber = $data['document_number'] ?? DocumentNumberService::generate('OUT');

            $outbound = Outbound::create([
                'document_number' => $docNumber,
                'item_request_id' => $data['item_request_id'] ?? null,
                'maintenance_ticket_id' => $data['maintenance_ticket_id'] ?? null,
                'user_id' => $user->id,
                'recipient_id' => $data['recipient_id'] ?? null,
                'date' => $data['date'] ?? now()->toDateString(),
                'status' => 'completed',
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($itemsData as $row) {
                $qty = (float) $row['quantity'];

                // Row-lock item and check availability
                $item = Item::where('id', $row['item_id'])->lockForUpdate()->firstOrFail();
                $balanceBefore = (float) $item->current_stock;

                if ($balanceBefore < $qty) {
                    throw new Exception("Stok untuk barang '{$item->name}' tidak mencukupi (Tersedia: {$balanceBefore}, Diminta: {$qty}). Stok tidak boleh negatif!");
                }

                $balanceAfter = $balanceBefore - $qty;
                $item->current_stock = $balanceAfter;
                $item->save();

                OutboundItem::create([
                    'outbound_id' => $outbound->id,
                    'item_id' => $item->id,
                    'quantity' => $qty,
                    'notes' => $row['notes'] ?? null,
                ]);

                // Record stock movement
                StockMovement::create([
                    'item_id' => $item->id,
                    'user_id' => $user->id,
                    'reference_type' => Outbound::class,
                    'reference_id' => $outbound->id,
                    'type' => 'out',
                    'quantity' => $qty,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'notes' => "Outbound #{$docNumber}" . ($outbound->notes ? " - {$outbound->notes}" : ''),
                ]);

                // Check min stock alert
                if ($item->isLowStock()) {
                    $this->notifyLowStock($item);
                }
            }

            AuditService::log('outbound_created', $outbound, null, $outbound->toArray());

            return $outbound;
        });
    }

    /**
     * Adjust stock from approved Stock Opname
     */
    public function adjustStock(Item $item, float $physicalStock, string $opnameNumber, User $user, ?string $notes = null): StockMovement
    {
        return DB::transaction(function () use ($item, $physicalStock, $opnameNumber, $user, $notes) {
            $lockedItem = Item::where('id', $item->id)->lockForUpdate()->firstOrFail();
            $balanceBefore = (float) $lockedItem->current_stock;
            $diff = $physicalStock - $balanceBefore;

            $type = $diff >= 0 ? 'adjustment_in' : 'adjustment_out';
            $qty = abs($diff);

            $lockedItem->current_stock = $physicalStock;
            $lockedItem->save();

            $movement = StockMovement::create([
                'item_id' => $lockedItem->id,
                'user_id' => $user->id,
                'reference_type' => 'App\Models\StockOpname',
                'reference_id' => null,
                'type' => $type,
                'quantity' => $qty,
                'balance_before' => $balanceBefore,
                'balance_after' => $physicalStock,
                'notes' => "Penyesuaian SO #{$opnameNumber}" . ($notes ? " - {$notes}" : ''),
            ]);

            return $movement;
        });
    }

    protected function notifyLowStock(Item $item): void
    {
        $admins = User::where('role', 'admin')->get();
        if ($admins->isNotEmpty()) {
            Notification::send($admins, new LowStockAlertNotification($item));
        }
    }
}
