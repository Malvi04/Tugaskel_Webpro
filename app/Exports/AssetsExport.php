<?php

namespace App\Exports;

use App\Models\Asset;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AssetsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $status;
    protected $categoryId;

    public function __construct($status = null, $categoryId = null)
    {
        $this->status = $status;
        $this->categoryId = $categoryId;
    }

    public function collection(): Enumerable
    {
        $query = Asset::with(['category', 'location', 'department'])->latest();

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Kode Aset',
            'Nama Aset',
            'Kategori',
            'Lokasi',
            'Departemen',
            'Nomor Seri',
            'Tanggal Pembelian',
            'Harga Perolehan (Rp)',
            'Nilai Buku Saat Ini (Rp)',
            'Status Aset',
        ];
    }

    public function map($asset): array
    {
        return [
            $asset->asset_code,
            $asset->name,
            $asset->category->name ?? '-',
            $asset->location->name ?? '-',
            $asset->department->name ?? '-',
            $asset->serial_number ?: '-',
            $asset->acquisition_date ? $asset->acquisition_date->format('d/m/Y') : '-',
            $asset->acquisition_value,
            $asset->acquisition_value,
            $asset->status,
        ];
    }
}
