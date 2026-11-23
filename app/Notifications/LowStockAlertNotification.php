<?php

namespace App\Notifications;

use App\Models\Item;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LowStockAlertNotification extends Notification
{
    use Queueable;

    public function __construct(public Item $item)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'low_stock',
            'title' => 'Peringatan Stok Minimum',
            'message' => "Stok barang '{$this->item->name}' tersisa {$this->item->current_stock} (Batas Minimum: {$this->item->min_stock}). Segera lakukan pemesanan ulang.",
            'url' => route('stock.items.index'),
            'item_id' => $this->item->id,
            'created_at' => now()->toIso8601String(),
        ];
    }
}
