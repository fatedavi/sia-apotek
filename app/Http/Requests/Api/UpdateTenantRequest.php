<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateTenantRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'npwp' => ['sometimes', 'nullable', 'string', 'max:255'],
            'is_pkp' => ['sometimes', 'boolean'],
            'vat_rate_pct' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
