<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssetTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'asset_id' => ['required', 'exists:assets,id'],
            'to_location_id' => ['nullable', 'exists:locations,id'],
            'to_department_id' => ['nullable', 'exists:departments,id'],
            'to_user_id' => ['nullable', 'exists:users,id'],
            'transfer_date' => ['required', 'date'],
            'reason' => ['required', 'string'],
        ];
    }
}
