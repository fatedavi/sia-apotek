<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Queue Names
    |--------------------------------------------------------------------------
    |
    | Heavy imports and reports run on the "redis-long" queue connection. The
    | matching worker (queue-heavy) consumes these queues with a long timeout.
    |
    */

    'queues' => [
        'default' => env('REDIS_QUEUE', 'default'),
        'imports' => env('SIA_IMPORT_QUEUE', 'imports'),
        'reports' => env('SIA_REPORT_QUEUE', 'reports'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Database Backups
    |--------------------------------------------------------------------------
    |
    | Backups are full pg_dump archives of the shared database. The backup is
    | intentionally global; tenant-scoped jobs carry TenantContext separately.
    |
    */

    'backup' => [
        'disk' => env('SIA_BACKUP_DISK', 'backups'),
        'keep_days' => (int) env('SIA_BACKUP_KEEP_DAYS', 14),
        'timezone' => env('SIA_BACKUP_TIMEZONE', 'Asia/Jakarta'),
        'timeout' => (int) env('SIA_BACKUP_TIMEOUT', 1800),
        'pg_dump' => env('SIA_PG_DUMP_BINARY', 'pg_dump'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Expiry Alerts
    |--------------------------------------------------------------------------
    |
    | Tenants may override these values through their settings JSON:
    | expiry_alert_days and expiry_alert_hour.
    |
    */

    'expiry' => [
        'days' => (int) env('SIA_EXPIRY_ALERT_DAYS', 90),
        'hour' => (int) env('SIA_EXPIRY_ALERT_HOUR', 7),
    ],

];
