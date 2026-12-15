<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Tenant */
final class TenantResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'npwp' => $this->npwp,
            'is_pkp' => $this->is_pkp,
            'vat_rate_pct' => $this->vat_rate_pct,
            'status' => $this->status,
        ];
    }
}
