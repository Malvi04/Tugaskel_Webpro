<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InboundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'document_number' => ['nullable', 'string', 'max:50', 'unique:inbounds,document_number'],
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.location_id' => ['nullable', 'exists:locations,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required' => 'Supplier wajib dipilih.',
            'items.required' => 'Minimal satu barang harus dimasukkan.',
            'items.*.item_id.required' => 'Barang harus dipilih.',
            'items.*.quantity.min' => 'Jumlah barang masuk minimal 0.01.',
        ];
    }
}
