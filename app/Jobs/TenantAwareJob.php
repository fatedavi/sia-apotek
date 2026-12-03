<?php

namespace App\Jobs;

use App\Jobs\Concerns\HasTenantContext;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Base class for jobs that operate on tenant data.
 *
 * Subclasses set their connection/queue/timeout and implement handle(). The
 * HasTenantContext trait installs TenantContext before handle() runs.
 */
abstract class TenantAwareJob implements ShouldQueue
{
    use Dispatchable;
    use HasTenantContext;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(int $tenantId, ?int $branchId = null)
    {
        $this->tenantId = $tenantId;
        $this->branchId = $branchId;
    }
}
