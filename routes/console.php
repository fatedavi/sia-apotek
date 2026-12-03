<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('sia:dispatch-expiry-alerts')
    ->hourly()
    ->onOneServer();

Schedule::command('sia:backup-database')
    ->dailyAt('01:00')
    ->timezone(config('sia.backup.timezone'))
    ->onOneServer()
    ->withoutOverlapping(120);

Schedule::command('queue:prune-failed --hours=168')
    ->daily()
    ->onOneServer();

Schedule::command('queue:prune-batches --hours=48')
    ->daily()
    ->onOneServer();
