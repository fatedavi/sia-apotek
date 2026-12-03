<?php

namespace Tests\Unit;

use App\Jobs\Middleware\TenantAware;
use App\Support\TenantContext;
use RuntimeException;
use stdClass;
use Tests\TestCase;

class TenantAwareMiddlewareTest extends TestCase
{
    public function test_middleware_sets_context_for_the_next_job(): void
    {
        $context = $this->app->make(TenantContext::class);
        $context->clear();

        $result = (new TenantAware(11, 22))->handle(new stdClass, function () use ($context): string {
            $this->assertSame(11, $context->id());
            $this->assertSame(22, $context->branchId());

            return 'handled';
        });

        $this->assertSame('handled', $result);
        $this->assertNull($context->id());
        $this->assertNull($context->branchId());
    }

    public function test_middleware_clears_context_when_the_job_throws(): void
    {
        $context = $this->app->make(TenantContext::class);
        $context->clear();

        try {
            (new TenantAware(11))->handle(new stdClass, function (): void {
                throw new RuntimeException('boom');
            });
        } catch (RuntimeException) {
            // Expected.
        }

        $this->assertNull($context->id());
        $this->assertNull($context->branchId());
    }
}
