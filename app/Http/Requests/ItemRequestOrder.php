<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequestOrder extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() || $this->user()?->isTechnician() || $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'purpose' => ['required', 'string', 'max:255'],
            'reason' => ['nullable', 'string'],
            'requested_date' => ['required', 'date'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_id' => ['required', 'exists:items,id'],
            'items.*.quantity_requested' => ['required', 'numeric', 'min:0.01'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ];
    }
}
