<?php

namespace App\Support;

use Closure;

/**
 * Holds the tenant and branch for the current request/job/command.
 *
 * The value is deliberately nullable: console commands, migrations and tests
 * often run without a tenant. A middleware or job can set it once the
 * authenticated user is known.
 */
final class TenantContext
{
    private ?int $tenantId = null;

    private ?int $branchId = null;

    public function id(): ?int
    {
        return $this->tenantId;
    }

    public function branchId(): ?int
    {
        return $this->branchId;
    }

    public function set(?int $tenantId, ?int $branchId = null): void
    {
        $this->tenantId = $tenantId;
        $this->branchId = $branchId;
    }

    /**
     * Run a callback with the given tenant/branch and restore the previous
     * context afterwards, even when the callback throws.
     */
    public function runFor(?int $tenantId, ?int $branchId, Closure $callback): mixed
    {
        $previousTenant = $this->tenantId;
        $previousBranch = $this->branchId;

        $this->set($tenantId, $branchId);

        try {
            return $callback();
        } finally {
            $this->set($previousTenant, $previousBranch);
        }
    }

    public function clear(): void
    {
        $this->set(null);
    }
}
