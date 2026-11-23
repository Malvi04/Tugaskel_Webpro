<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DisposalProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() || $this->user()?->isTechnician();
    }

    public function rules(): array
    {
        return [
            'asset_id' => ['required', 'exists:assets,id'],
            'disposal_method' => ['required', 'in:Jual,Hibah,Musnahkan'],
            'estimated_residual_value' => ['required', 'numeric', 'min:0'],
            'repair_cost_estimate' => ['nullable', 'numeric', 'min:0'],
            'reason' => ['required', 'string'],
            'technician_recommendation' => ['nullable', 'string'],
        ];
    }
}
