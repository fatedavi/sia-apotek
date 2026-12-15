<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class StoreBranchRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;

        return [
            'code' => ['required', 'string', 'max:255', Rule::unique('branches', 'code')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'license_number' => ['nullable', 'string', 'max:255'],
            'pharmacist_in_charge_id' => ['nullable', 'integer', Rule::exists('pharmacists', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'is_main' => ['boolean'],
        ];
    }
}
