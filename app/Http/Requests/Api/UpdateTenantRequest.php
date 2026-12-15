<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateTenantRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'npwp' => ['nullable', 'string', 'max:255'],
            'is_pkp' => ['boolean'],
            'vat_rate_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
