<?php

namespace App\Console\Commands;

use App\Jobs\SendExpiryAlerts;
use App\Models\Tenant;
use Illuminate\Console\Command;

class DispatchExpiryAlerts extends Command
{
    protected $signature = 'sia:dispatch-expiry-alerts
                            {--tenant= : Only dispatch for this tenant id}
                            {--force : Ignore the tenant local alert hour}';

    protected $description = 'Dispatch expiry alert jobs for every active tenant';

    public function handle(): int
    {
        $dispatched = 0;

        Tenant::query()
            ->where('status', 'active')
            ->when($this->option('tenant') !== null, fn ($query) => $query->whereKey((int) $this->option('tenant')))
            ->orderBy('id')
            ->eachById(function (Tenant $tenant) use (&$dispatched): void {
                if (! $this->option('force') && ! $this->alertHourHasPassed($tenant)) {
                    return;
                }

                SendExpiryAlerts::dispatch($tenant->id);
                $dispatched++;
            }, 100);

        $this->info("Dispatched {$dispatched} expiry alert job(s).");

        return self::SUCCESS;
    }

    private function alertHourHasPassed(Tenant $tenant): bool
    {
        $timezone = $tenant->timezone ?: (string) config('app.timezone');
        $settings = is_array($tenant->settings) ? $tenant->settings : [];
        $alertHour = (int) ($settings['expiry_alert_hour'] ?? config('sia.expiry.hour', 7));

        return now($timezone)->hour >= $alertHour;
    }
}
