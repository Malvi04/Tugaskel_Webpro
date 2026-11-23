<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('unit')?->id;
        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('units', 'code')->ignore($id)],
            'name' => ['required', 'string', 'max:100'],
        ];
    }
}
