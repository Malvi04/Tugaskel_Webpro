<?php

namespace App\Exports;

use App\Models\MaintenanceTicket;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MaintenanceCostExport implements FromCollection, WithHeadings, WithMapping
{
    protected $dateFrom;
    protected $dateTo;

    public function __construct($dateFrom = null, $dateTo = null)
    {
        $this->dateFrom = $dateFrom;
        $this->dateTo = $dateTo;
    }

    public function collection(): Enumerable
    {
        $query = MaintenanceTicket::with(['asset', 'technician', 'damageReport', 'parts.item'])->latest();

        if ($this->dateFrom) {
            $query->whereDate('created_at', '>=', $this->dateFrom);
        }

        if ($this->dateTo) {
            $query->whereDate('created_at', '<=', $this->dateTo);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No. Tiket',
            'Kode Aset',
            'Nama Aset',
            'Teknisi',
            'Prioritas',
            'Status',
            'Biaya Jasa (Rp)',
            'Total Biaya Parts (Rp)',
            'Total Biaya (Rp)',
            'Tanggal Selesai',
        ];
    }

    public function map($t): array
    {
        $partsCost = $t->parts->sum('total_price');
        $total = (float)$t->cost + (float)$partsCost;

        return [
            $t->ticket_number,
            $t->asset->asset_code ?? '-',
            $t->asset->name ?? '-',
            $t->technician->name ?? '-',
            $t->damageReport->urgency ?? '-',
            $t->status,
            $t->cost,
            $partsCost,
            $total,
            $t->end_date ? $t->end_date->format('d/m/Y') : '-',
        ];
    }
}
