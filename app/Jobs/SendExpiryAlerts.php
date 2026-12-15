<?php

namespace App\Jobs;

use App\Models\StockBatch;
use App\Models\Tenant;
use App\Models\TenantDatabaseNotification;
use App\Models\User;
use App\Notifications\ExpiryAlertNotification;
use Illuminate\Support\Facades\Notification;

class SendExpiryAlerts extends TenantAwareJob
{
    public $queue = 'default';

    public $timeout = 120;

    public $tries = 3;

    /** @var list<int> */
    public $backoff = [60, 300, 900];

    public function handle(): void
    {
        $tenant = Tenant::query()->find($this->tenantId);

        if (! $tenant) {
            return;
        }

        $timezone = $tenant->timezone ?: (string) config('app.timezone');
        $today = now($timezone)->startOfDay();

        if ($this->alreadySentToday($tenant->id, $today->copy()->utc())) {
            return;
        }

        $settings = is_array($tenant->settings) ? $tenant->settings : [];
        $days = max(0, (int) ($settings['expiry_alert_days'] ?? config('sia.expiry.days', 90)));
        $threshold = now($timezone)->addDays($days)->toDateString();

        $batches = StockBatch::query()
            ->with(['product:id,code,name', 'branch:id,code,name'])
            ->where('tenant_id', $tenant->id)
            ->where('status', 'available')
            ->where('qty_on_hand', '>', 0)
            ->whereNotNull('expiry_date')
            ->whereDate('expiry_date', '<=', $threshold)
            ->when($this->branchId !== null, fn ($query) => $query->where('branch_id', $this->branchId))
            ->orderBy('expiry_date')
            ->get();

        if ($batches->isEmpty()) {
            return;
        }

        $notification = new ExpiryAlertNotification([
            'tenant_id' => $tenant->id,
            'generated_at' => now($timezone)->toIso8601String(),
            'threshold_days' => $days,
            'expiring_count' => $batches->count(),
            'total_qty' => round((float) $batches->sum('qty_on_hand'), 4),
            'nearest_expiry' => $batches->first()?->expiry_date?->toDateString(),
            'items' => $batches->take(50)->map(fn (StockBatch $batch): array => [
                'batch_id' => $batch->id,
                'batch_number' => $batch->batch_number,
                'product' => $batch->product?->name,
                'branch' => $batch->branch?->name,
                'expiry_date' => $batch->expiry_date?->toDateString(),
                'qty_on_hand' => (float) $batch->qty_on_hand,
            ])->values()->all(),
        ]);

        User::query()
            ->where('tenant_id', $tenant->id)
            ->where('is_active', true)
            ->when($this->branchId !== null, fn ($query) => $query->where('branch_id', $this->branchId))
            ->chunkById(100, function ($users) use ($notification): void {
                Notification::send($users, $notification);
            });
    }

    private function alreadySentToday(int $tenantId, \DateTimeInterface $startOfDay): bool
    {
        return TenantDatabaseNotification::query()
            ->where('type', ExpiryAlertNotification::class)
            ->where('tenant_id', $tenantId)
            ->where('created_at', '>=', $startOfDay)
            ->exists();
    }
}
