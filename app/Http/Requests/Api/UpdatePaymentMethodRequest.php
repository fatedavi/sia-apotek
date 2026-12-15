<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdatePaymentMethodRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;

        return [
            'code' => ['required', 'string', 'max:255', Rule::unique('payment_methods', 'code')->where(fn ($q) => $q->where('tenant_id', $tenantId))->ignore($this->route('payment_method'))],
            'name' => ['required', 'string', 'max:255'],
            'method_type' => ['required', 'string', Rule::in(['cash', 'bank', 'digital', 'credit'])],
            'fee_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
