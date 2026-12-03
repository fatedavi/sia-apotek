<?php

namespace Tests\Feature;

use Tests\TestCase;

class SchedulerTest extends TestCase
{
    public function test_tenant_and_backup_commands_are_scheduled(): void
    {
        $this->artisan('schedule:list')
            ->expectsOutputToContain('sia:dispatch-expiry-alerts')
            ->expectsOutputToContain('sia:backup-database')
            ->assertSuccessful();
    }
}
