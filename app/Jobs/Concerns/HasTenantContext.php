<?php

namespace App\Jobs\Concerns;

use App\Jobs\Middleware\TenantAware;

/**
 * Adds tenant context handling to a queued job.
 *
 * Jobs using this trait must set the public $tenantId property before the job
 * is pushed (the TenantAwareJob base class does that through its constructor).
 */
trait HasTenantContext
{
    public int $tenantId;

    public ?int $branchId = null;

    /** @return list<TenantAware> */
    public function middleware(): array
    {
        return [new TenantAware($this->tenantId, $this->branchId)];
    }

    public function displayName(): string
    {
        return static::class.' [tenant:'.$this->tenantId.']';
    }
}
