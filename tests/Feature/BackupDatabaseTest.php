<?php

namespace Tests\Feature;

use Illuminate\Process\PendingProcess;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackupDatabaseTest extends TestCase
{
    public function test_backup_command_runs_pg_dump_and_prunes_old_files(): void
    {
        Storage::fake('backups');
        config([
            'sia.backup.disk' => 'backups',
            'sia.backup.keep_days' => 7,
            'sia.backup.pg_dump' => 'pg_dump',
        ]);

        $oldFile = 'sia-apotek-old.dump';
        Storage::disk('backups')->put($oldFile, 'old');
        touch(
            Storage::disk('backups')->path($oldFile),
            now()->subDays(30)->getTimestamp(),
        );

        Process::fake(function (PendingProcess $process): mixed {
            foreach ($process->command as $argument) {
                if (str_starts_with($argument, '--file=')) {
                    file_put_contents(substr($argument, 7), 'backup-data');
                }
            }

            return Process::result();
        });

        $this->artisan('sia:backup-database')->assertSuccessful();

        Process::assertRan(
            fn (PendingProcess $process): bool => in_array('pg_dump', $process->command, true),
        );

        $files = Storage::disk('backups')->files();

        $this->assertNotContains($oldFile, $files);
        $this->assertCount(1, $files);
        $this->assertStringStartsWith('sia-apotek-', $files[0]);
    }

    public function test_dry_run_does_not_execute_pg_dump(): void
    {
        Process::fake();

        config([
            'sia.backup.disk' => 'backups',
            'sia.backup.pg_dump' => 'pg_dump',
        ]);

        $this->artisan('sia:backup-database', ['--dry-run' => true])
            ->assertSuccessful();

        Process::assertNothingRan();
    }
}
