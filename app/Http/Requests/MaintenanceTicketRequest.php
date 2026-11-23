<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MaintenanceTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isTechnician() || $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'technician_id' => ['nullable', 'exists:users,id'],
            'diagnosis' => ['nullable', 'string'],
            'action_taken' => ['nullable', 'string'],
            'status' => ['required', 'in:Dilaporkan,Diagnosa,Dalam Perbaikan,Selesai,Tidak Dapat Diperbaiki'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
            'total_cost' => ['nullable', 'numeric', 'min:0'],
            'disposal_recommended' => ['nullable', 'boolean'],
            'disposal_reason' => ['nullable', 'string'],
            'parts' => ['nullable', 'array'],
            'parts.*.item_id' => ['required_with:parts', 'exists:items,id'],
            'parts.*.quantity' => ['required_with:parts', 'numeric', 'min:0.01'],
        ];
    }
}
