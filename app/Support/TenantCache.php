<?php

namespace App\Support;

use Closure;
use DateInterval;
use DateTimeInterface;
use Illuminate\Support\Facades\Cache;
use LogicException;

/**
 * Builds cache keys that are isolated per tenant.
 *
 * Redis cache keys are global by default, so every cached value that belongs
 * to a tenant must go through this helper (or use the same prefix).
 */
final class TenantCache
{
    public function __construct(private readonly TenantContext $context) {}

    public function key(string $key, ?int $tenantId = null): string
    {
        $tenantId ??= $this->context->id();

        if ($tenantId === null) {
            throw new LogicException('A tenant must be set before using TenantCache.');
        }

        return "tenant:{$tenantId}:{$key}";
    }

    public function remember(
        string $key,
        DateInterval|DateTimeInterface|int $ttl,
        Closure $callback,
        ?int $tenantId = null,
    ): mixed {
        return Cache::remember($this->key($key, $tenantId), $ttl, $callback);
    }

    public function put(
        string $key,
        mixed $value,
        DateInterval|DateTimeInterface|int|null $ttl = null,
        ?int $tenantId = null,
    ): bool {
        return Cache::put($this->key($key, $tenantId), $value, $ttl);
    }

    public function forget(string $key, ?int $tenantId = null): bool
    {
        return Cache::forget($this->key($key, $tenantId));
    }
}
