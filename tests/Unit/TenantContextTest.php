<?php

namespace Tests\Unit;

use App\Support\TenantContext;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class TenantContextTest extends TestCase
{
    public function test_run_for_sets_and_restores_context(): void
    {
        $context = new TenantContext;
        $context->set(1, 2);

        $result = $context->runFor(3, 4, function () use ($context): string {
            $this->assertSame(3, $context->id());
            $this->assertSame(4, $context->branchId());

            return 'done';
        });

        $this->assertSame('done', $result);
        $this->assertSame(1, $context->id());
        $this->assertSame(2, $context->branchId());
    }

    public function test_run_for_restores_context_after_an_exception(): void
    {
        $context = new TenantContext;
        $context->set(7, 8);

        try {
            $context->runFor(9, 10, function (): void {
                throw new RuntimeException('boom');
            });
        } catch (RuntimeException) {
            // Expected.
        }

        $this->assertSame(7, $context->id());
        $this->assertSame(8, $context->branchId());
    }

    public function test_clear_removes_both_ids(): void
    {
        $context = new TenantContext;
        $context->set(1, 2);
        $context->clear();

        $this->assertNull($context->id());
        $this->assertNull($context->branchId());
    }
}
