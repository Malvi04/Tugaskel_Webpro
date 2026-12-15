<?php

namespace App\Exports;

use App\Models\Item;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ItemsStockExport implements FromCollection, WithHeadings, WithMapping
{
    protected $categoryId;
    protected $locationId;

    public function __construct($categoryId = null, $locationId = null)
    {
        $this->categoryId = $categoryId;
        $this->locationId = $locationId;
    }

    public function collection(): Enumerable
    {
        $query = Item::with(['category', 'unit', 'location'])->orderBy('name');

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->locationId) {
            $query->where('location_id', $this->locationId);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Kode Barang',
            'Nama Barang',
            'Kategori',
            'Lokasi Rak',
            'Satuan',
            'Stok Saat Ini',
            'Min Stok',
            'Harga Satuan (Rp)',
            'Total Nilai Stok (Rp)',
            'Status Stok',
        ];
    }

    public function map($item): array
    {
        $totalVal = (float)$item->current_stock * (float)$item->price;
        $status = $item->current_stock <= $item->min_stock ? 'Menipis' : 'Aman';

        return [
            $item->code,
            $item->name,
            $item->category->name ?? '-',
            $item->location->name ?? '-',
            $item->unit->name ?? '-',
            $item->current_stock,
            $item->min_stock,
            $item->price,
            $totalVal,
            $status,
        ];
    }
}
