<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssetLoanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaff() || $this->user()?->isAdmin() || $this->user()?->isTechnician();
    }

    public function rules(): array
    {
        return [
            'asset_id' => ['required', 'exists:assets,id'],
            'loan_date' => ['required', 'date'],
            'expected_return_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'purpose' => ['required', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
