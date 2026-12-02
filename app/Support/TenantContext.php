<?php

namespace App\Support;

/**
 * Holds the tenant for the current request/job.
 *
 * The value is deliberately nullable: console commands, migrations and tests
 * often run without a tenant. A middleware or job can set it once the
 * authenticated user is known.
 */
final class TenantContext
{
    private ?int $tenantId = null;

    public function id(): ?int
    {
        return $this->tenantId;
    }

    public function set(?int $tenantId): void
    {
        $this->tenantId = $tenantId;
    }

    public function clear(): void
    {
        $this->tenantId = null;
    }
}
