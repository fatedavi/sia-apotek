<?php

namespace App\Jobs\Middleware;

use App\Support\TenantContext;
use Closure;

/**
 * Sets TenantContext for the duration of a queued job.
 */
final class TenantAware
{
    public function __construct(
        private readonly int $tenantId,
        private readonly ?int $branchId = null,
    ) {}

    public function handle(object $job, Closure $next): mixed
    {
        return app(TenantContext::class)->runFor(
            $this->tenantId,
            $this->branchId,
            fn () => $next($job),
        );
    }
}
