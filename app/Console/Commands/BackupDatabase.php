<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;

class BackupDatabase extends Command
{
    protected $signature = 'sia:backup-database
                            {--dry-run : Print the pg_dump command without running it}
                            {--keep= : Number of days to keep backups (defaults to SIA_BACKUP_KEEP_DAYS)}';

    protected $description = 'Create a full PostgreSQL backup and prune old backup files';

    public function handle(): int
    {
        $connection = config('database.connections.pgsql');
        $disk = (string) config('sia.backup.disk', 'backups');
        $keepDays = $this->option('keep') !== null
            ? max(0, (int) $this->option('keep'))
            : max(0, (int) config('sia.backup.keep_days', 14));

        if (! is_array($connection) || empty($connection['database'])) {
            $this->error('The pgsql database connection is not configured.');

            return self::FAILURE;
        }

        $filename = 'sia-apotek-'.now()->format('Ymd-His').'.dump';
        $temporaryFile = tempnam(sys_get_temp_dir(), 'sia-backup-');

        if ($temporaryFile === false) {
            $this->error('Unable to create a temporary backup file.');

            return self::FAILURE;
        }

        $command = $this->pgDumpCommand($connection, $temporaryFile);

        if ($this->option('dry-run')) {
            @unlink($temporaryFile);

            $this->line('Would run: '.implode(' ', $command));
            $this->line('PGPASSWORD is passed through the process environment, not the command line.');

            return self::SUCCESS;
        }

        $startedAt = hrtime(true);

        $result = Process::timeout((int) config('sia.backup.timeout', 1800))
            ->env($this->processEnvironment($connection))
            ->run($command);

        if (! $result->successful()) {
            @unlink($temporaryFile);

            $this->error('pg_dump failed: '.trim($result->errorOutput()));

            return self::FAILURE;
        }

        clearstatcache(true, $temporaryFile);

        if (! is_file($temporaryFile) || filesize($temporaryFile) === 0) {
            @unlink($temporaryFile);

            $this->error('pg_dump completed but produced an empty backup file.');

            return self::FAILURE;
        }

        $stream = fopen($temporaryFile, 'rb');

        if ($stream === false) {
            @unlink($temporaryFile);

            $this->error('Unable to read the temporary backup file.');

            return self::FAILURE;
        }

        $written = false;

        try {
            $written = Storage::disk($disk)->writeStream($filename, $stream);
        } finally {
            fclose($stream);
            @unlink($temporaryFile);
        }

        if (! $written) {
            $this->error("Unable to write the backup to the [{$disk}] disk.");

            return self::FAILURE;
        }

        $this->prune($disk, $keepDays);

        $duration = round((hrtime(true) - $startedAt) / 1e9, 2);
        $size = Storage::disk($disk)->size($filename);

        $this->info("Backup written to {$disk}:{$filename} ({$size} bytes, {$duration}s).");

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $connection
     * @return list<string>
     */
    private function pgDumpCommand(array $connection, string $temporaryFile): array
    {
        return [
            (string) config('sia.backup.pg_dump', 'pg_dump'),
            '--format=custom',
            '--compress=9',
            '--no-owner',
            '--no-acl',
            '--host='.(string) ($connection['host'] ?? '127.0.0.1'),
            '--port='.(string) ($connection['port'] ?? '5432'),
            '--username='.(string) ($connection['username'] ?? ''),
            '--dbname='.(string) ($connection['database'] ?? ''),
            '--file='.$temporaryFile,
        ];
    }

    /**
     * @param  array<string, mixed>  $connection
     * @return array<string, string>
     */
    private function processEnvironment(array $connection): array
    {
        $environment = [
            'PGPASSWORD' => (string) ($connection['password'] ?? ''),
        ];

        if (! empty($connection['sslmode'])) {
            $environment['PGSSLMODE'] = (string) $connection['sslmode'];
        }

        return $environment;
    }

    private function prune(string $disk, int $keepDays): void
    {
        $cutoff = now()->subDays($keepDays)->getTimestamp();

        foreach (Storage::disk($disk)->files() as $file) {
            if (! str_ends_with($file, '.dump')) {
                continue;
            }

            if (Storage::disk($disk)->lastModified($file) < $cutoff) {
                Storage::disk($disk)->delete($file);
            }
        }
    }
}
