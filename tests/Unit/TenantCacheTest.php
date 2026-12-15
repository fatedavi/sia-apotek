<?php

namespace Tests\Unit;

use App\Support\TenantCache;
use App\Support\TenantContext;
use Illuminate\Support\Facades\Cache;
use LogicException;
use Tests\TestCase;

class TenantCacheTest extends TestCase
{
    public function test_keys_are_prefixed_with_the_active_tenant(): void
    {
        $context = $this->app->make(TenantContext::class);
        $context->set(42);

        $cache = $this->app->make(TenantCache::class);

        $this->assertSame('tenant:42:report:1', $cache->key('report:1'));
        $this->assertSame('tenant:7:report:1', $cache->key('report:1', 7));
    }

    public function test_a_tenant_is_required(): void
    {
        $this->app->make(TenantContext::class)->clear();

        $this->expectException(LogicException::class);

        $this->app->make(TenantCache::class)->key('report:1');
    }

    public function test_values_are_cached_under_the_tenant_key(): void
    {
        $this->app->make(TenantContext::class)->set(42);
        $cache = $this->app->make(TenantCache::class);

        $cache->put('answer', 42, 60);

        $this->assertSame(42, Cache::get('tenant:42:answer'));

        $cache->forget('answer');

        $this->assertNull(Cache::get('tenant:42:answer'));
    }
}
