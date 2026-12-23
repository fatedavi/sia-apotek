<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

final class UpdateUserRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $user = $this->user();

        if ($user !== null && $user->branch_id !== null) {
            $this->merge(['branch_id' => $user->branch_id]);
        }
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;
        $userId = $this->route('user');

        return [
            'branch_id' => ['required', 'integer', Rule::exists('branches', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'role_id' => ['required', 'integer', Rule::exists('roles', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'pharmacist_id' => ['nullable', 'integer', Rule::exists('pharmacists', 'id')->where(fn ($q) => $q->where('tenant_id', $tenantId))],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->where(fn ($q) => $q->where('tenant_id', $tenantId))->ignore($userId)],
            'is_active' => ['boolean'],
            'password' => ['sometimes', 'string', 'min:8'],
        ];
    }
}
