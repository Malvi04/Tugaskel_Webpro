<?php

namespace App\Exports;

use App\Models\StockMovement;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockMovementsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $dateFrom;
    protected $dateTo;
    protected $itemId;

    public function __construct($dateFrom = null, $dateTo = null, $itemId = null)
    {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
        $this->itemId = $itemId;
    }

    public function collection(): Enumerable
    {
        $query = StockMovement::with(['item.unit', 'user'])->latest();

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        if ($this->itemId) {
            $query->where('item_id', $this->itemId);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Waktu',
            'Kode Barang',
            'Nama Barang',
            'Tipe Mutasi',
            'Jumlah',
            'Satuan',
            'Saldo Sebelum',
            'Saldo Sesudah',
            'Petugas',
            'Keterangan',
        ];
    }

    public function map($m): array
    {
        return [
            $m->created_at->format('d/m/Y H:i'),
            $m->item->code ?? '-',
            $m->item->name ?? '-',
            strtoupper($m->type),
            $m->quantity,
            $m->item->unit->name ?? '-',
            $m->balance_before,
            $m->balance_after,
            $m->user->name ?? '-',
            $m->notes,
        ];
    }
}
