<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class SaveSettingsRequest extends FormRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'settings' => ['required', 'array', 'min:1'],
            'settings.*.id' => ['nullable', 'integer'],
            'settings.*.branch_id' => ['nullable', 'integer', Rule::exists('branches', 'id')->where(fn ($q) => $q->where('tenant_id', $this->user()?->tenant_id))],
            'settings.*.key' => ['required', 'string', Rule::in([
                'costing_method',
                'sales.block_below_cost',
                'stock.expiry_alert_days',
                'receipt.header',
                'receipt.footer',
                'receipt.paper_width',
            ])],
            'settings.*.value' => ['nullable'],
        ];
    }
}
