# SIA Apotek — agent notes

## Runtime & setup

- Laravel 13.44 / PHP 8.5 / Postgres 17. Host has PHP + Composer (Herd Lite), so DB-free Artisan and tests can run directly; the host has no Node/npm (Sail has Node 24/npm 12).
- DB-backed commands (`migrate`, `db:*`, DB tests) must run in Sail: `docker compose up -d laravel.test` (also starts `pgsql`), then `docker compose exec -T laravel.test php artisan ...`. `.env` uses `DB_HOST=pgsql`, which only resolves inside the compose network; port 5432 is not published, so host Artisan DB commands hang/fail.
- Fresh clone: run `composer install` on the host before `docker compose up` — Sail's build context is `vendor/laravel/sail/runtimes/8.5`, so the image cannot build without `vendor/`.
- `.env` is gitignored and absent on a fresh clone. `.env.example` is SQLite and the tracked `.env]` (sic) is MySQL; both are wrong for dev. Set `DB_CONNECTION=pgsql`, `DB_HOST=pgsql`, `DB_PORT=5432`, `DB_DATABASE`/`DB_USERNAME`/`DB_PASSWORD`, `APP_PORT=8081`, `WWWUSER`/`WWWGROUP`, then `php artisan key:generate`. Don't use `composer setup`: it copies the SQLite `.env.example` and runs host `npm`, which is unavailable.
- App: http://localhost:8081 (Sail's supervisor already runs `artisan serve` on port 80). Docker project name: `sia-apotek-staging`.
- Frontend commands also run in Sail: `docker compose exec -T laravel.test npm install`, then `... npm run build` (Vite/Tailwind).
- Boost MCP is wired through host `php artisan boost:mcp` (`opencode.json`, `.mcp.json`) and starts, but its DB tools fail on the host (`could not translate host name "pgsql"`). Use Sail Artisan or `docker compose exec -T pgsql psql ...` for database inspection.

## Redis, queues & scheduler

- `compose.yaml` now defines `redis`, `queue` (default queue), `queue-heavy` (`imports,reports`) and `scheduler` (`schedule:work`) alongside `laravel.test` and `pgsql`. Start everything with `docker compose up -d`.
- Cache, queue and general Redis data use separate databases: `REDIS_DB=0`, `REDIS_CACHE_DB=1`, `REDIS_QUEUE_DB=2`. `SESSION_DRIVER` remains `database`. `.env` uses `REDIS_HOST=redis`; host Redis is not available, so run cache/queue commands in Sail.
- `config/queue.php` has `redis` (`retry_after=150`) and `redis-long` (`retry_after=3900`). Heavy jobs must set `$connection = 'redis-long'` and queue `imports` or `reports`; the `queue-heavy` worker has a 3600s timeout.
- Both Redis queue connections use `after_commit=true`, so dispatch jobs after the surrounding database transaction commits.
- Tenant-aware jobs extend `App\Jobs\TenantAwareJob` (or use `App\Jobs\Concerns\HasTenantContext`). They carry scalar `tenantId`/`branchId`; `App\Jobs\Middleware\TenantAware` sets `TenantContext` for `handle()` and restores it afterwards. Never put tenant ids from untrusted HTTP input directly into job payloads.
- `TenantContext::runFor()` saves/restores the previous tenant and branch, including on exceptions. `App\Support\TenantCache` prefixes cache keys with `tenant:{id}:`; use it for tenant-scoped cached values.
- Scheduler entries are in `routes/console.php`: `sia:dispatch-expiry-alerts` hourly (fans out one `SendExpiryAlerts` job per active tenant, checked against the tenant's local alert hour), `sia:backup-database` daily at 01:00 Asia/Jakarta, and queue pruning. `onOneServer()`/`withoutOverlapping()` use Redis locks.
- `php artisan sia:backup-database` writes a full `pg_dump` custom archive to the private `backups` disk (`storage/app/private/backups`) and prunes files older than `SIA_BACKUP_KEEP_DAYS`. Backups are global by design; tenant context is not applied to the dump.
- Expiry alerts are in-app only. The `notifications` table (migration `2026_12_03_000000`) has nullable `tenant_id`/`branch_id`; `App\Models\TenantDatabaseNotification` fills them from `TenantContext`, and `User::notifications()` uses that model. `SIA_EXPIRY_ALERT_DAYS`/`SIA_EXPIRY_ALERT_HOUR` are defaults, overridable per tenant via `settings.expiry_alert_days`/`settings.expiry_alert_hour`.
- After changing queue code, run `docker compose exec -T laravel.test php artisan queue:restart` and restart the scheduler container.

## Verify

- Tests: `php artisan test --compact <path> --filter=<name>` on the host for DB-free tests. Once a test touches the DB, run it in Sail. After PHP edits: `vendor/bin/pint --dirty --format agent` (works on host).
- `phpunit.xml` forces `APP_ENV=testing` and `DB_DATABASE=testing`, but the `testing` database does not exist in the dev Postgres volume. Create it before using `RefreshDatabase`:
  `docker compose exec -T pgsql sh -lc 'psql -U "$POSTGRES_USER" -d postgres -c "CREATE DATABASE testing;"'`
- Schema check (read-only): `docker compose exec -T laravel.test php artisan migrate:status` (no `Pending` rows) and `... php artisan db:show --counts`. Apply with `... php artisan migrate --force`.

## Code & schema

- Route `/` only. `app/Models` has one Eloquent model per business table (120 models); `User` is the auth model. Domain schema is 128 tables (~120 business) created by the ten `database/migrations/2026_12_01_*` migrations plus `2026_12_02_000000_align_sia_schema_with_pdf` and `2026_12_02_000001_add_remaining_sia_check_constraints` for the PDF fixes.
- `App\Support\SiaRelations` is the single source of truth for FKs and indexes: `2026_12_01_000008_add_sia_foreign_keys` creates constraints and `..._000009_add_sia_foreign_key_indexes` creates indexes from its 458 relations. Add new relations there, not by hand. If migrations already ran, add a new migration or `migrate:fresh`; editing an applied migration has no effect.
- `App\Support\SiaChecks` holds the documented CHECK constraints (enum values plus non-negative stock, 84 total). `App\Support\TenantContext` and `App\Models\Concerns\BelongsToTenant` add an optional tenant global scope; set the tenant from auth/middleware when the app gets routes. `tests/Feature/SiaSchemaTest.php` verifies FKs, checks, fixed columns, and model coverage.
- `SiaSchema::columns()` adds shared columns: `tenant_id` unless `scoped: false`, plus nullable `branch_id` when scoped unless `branch: false`; audit fields, timestamps, and soft deletes when `master: true`; `pivot: true` skips the `id`. Use `SiaSchema::unique()` for tenant-scoped uniqueness. FKs always target `id`, named `{table}_{column}_foreign`; the index migration adds `..._index` except where an index already covers the column.
- `users` is tenant-scoped: migration `2026_12_01_000000` drops the global email unique, adds tenant/branch/pharmacist columns, and makes email unique per tenant (`(tenant_id, email)`).
- Specs (`SIA Apotek Ringkasan Database...pdf`, BRD, Panduan, ERD) are gitignored; `SiaRelations` is the checked-in schema truth. `README.md` is stock Laravel boilerplate.

## Support classes (`app/Support`)

These classes are the schema source of truth. Add changes to the maps here (plus a new migration if already applied), not inline in migrations.

- `SiaSchema` — shared column builder for the create migrations. `columns()` adds `id`, `tenant_id`, nullable `branch_id` + `(tenant_id, branch_id)` index (or a `tenant_id` index when `branch: false`), `created_by`/`updated_by`, timestamps, and optional `deleted_at` (`master: true`); `pivot: true` skips `id`. `unique()` always creates `(tenant_id, column)`, so uniqueness is per tenant.
- `SiaRelations` — source of truth for the 458 FKs. `MODULES` maps child table => [column => parent], grouped like the PDF. `all()` flattens to `{table, column, parent, name: {table}_{column}_foreign}`; `needsIndex()` skips `tenant_id` (covered by the composite index) and the two RBAC `role_id` columns (already unique). `2026_12_01_000008` creates the FKs, `..._000009` the indexes, `SiaSchemaTest` asserts they exist, and the model relations were generated from it.
- `SiaChecks` — source of truth for the 84 CHECKs. `ENUMS` lists the documented enum values; `NON_NEGATIVE` covers `stock_batches.qty_on_hand` and `stock_movements.balance_after`. `all()` yields `{table, column, name: {table}_{column}_check, expression: "col" IN (...) | "col" >= 0}`. They are enforced at DB level so imports, jobs, and direct SQL cannot bypass validation; format-only values (`document_sequences.period`) are excluded. Added by `2026_12_02_000000` (single-line comments) and `..._000001` (seven multi-line ones).
- `TenantContext` — request/job-scoped singleton holding a nullable tenant id (`id()` / `set()` / `clear()`), registered in `AppServiceProvider`. `App\Models\Concerns\BelongsToTenant` reads it for the `tenant` global scope and auto-fills `tenant_id` on create. While null the scope is inactive, so migrations, seeders, and console commands work. No middleware sets it yet, so tenant isolation is not enforced at runtime; clear it between queue jobs.

## Recent schema work (2026-12-02)

Why these changes were needed:

- `shift_schedules` and `attendance_schedules` were missing `start_time`/`end_time` from the PDF, so schedules could not store a time of day. Added as `time` columns in `2026_12_02_000000_align_sia_schema_with_pdf`.
- `stock_movements.balance_after` was `decimal(18,2)` while stock quantities use four decimals. Changed to `decimal(18,4)` so the stock card does not drift from rounding.
- The PDF documents allowed values for enum-like columns, but the database had zero CHECK constraints. `SiaChecks` now centralises 84 CHECKs (enum values + non-negative stock). `2026_12_02_000000` adds the single-line ones; `2026_12_02_000001` adds seven whose comments wrap across lines in the PDF.
- Only `User` existed as a model. The other 119 were generated from `SiaRelations` plus live columns (casts, soft deletes, `belongsTo`/`hasMany`/`morphTo`, `BelongsToTenant`). `User` was extended with tenant/branch/pharmacist fields and its 17 inverse relations.
- `users.tenant_id` is NOT NULL, but there was no tenant scope. `TenantContext` + `BelongsToTenant` add an opt-in global scope and auto-fill `tenant_id` on create, without breaking migrations/seeders (the scope stays inactive while no tenant is set).
- `UserFactory` and `DatabaseSeeder` failed on `users.tenant_id`. They now create/reuse a demo tenant, branch, pharmacist, and admin (`admin@example.com` / `password`); `TenantFactory` was added.
- `tests/Feature/SiaSchemaTest.php` locks the fixes in: 458 FKs, all checks, the four time columns, `balance_after` scale, and one model per business table.

Rules kept: applied migrations are not edited — schema fixes go in new `2026_12_02_*` migrations. `SiaRelations` remains the source of truth for FKs/indexes, `SiaChecks` for CHECK constraints.

## ERD conformance (verified 2026-12-02)

- 120/120 ERD entities have a table and an Eloquent model.
- 371/371 ERD columns exist. The 120 business tables hold 1,612 columns (the full public schema has 1,654 including framework tables) because `SiaSchema` adds `tenant_id`, nullable `branch_id`, and audit/timestamp/soft-delete columns.
- 238/238 ERD relationships exist as real FKs, and the 25 mandatory (`||--|{`) child FKs are NOT NULL.
- 10/10 ERD `UK` columns are covered by unique indexes (often tenant-scoped, e.g. `(tenant_id, code)`).
- The DB is a deliberate superset: `SiaRelations` defines 458 FKs, including tenant/branch/audit links the conceptual ERD omits. No ERD relation is missing.
- Three ERD entities have no relation lines: `platform_admins` (global), `label_templates` (global), and `file_attachments` (polymorphic `owner_id`, modelled with `morphTo`).
- Not yet represented: PostgreSQL RLS (security requirement in the BRD/PDF), deferred until auth middleware exists. The ERD is conceptual, so it does not constrain column types, CHECK values, or indexes; those follow the schema PDF.

Conclusion: structurally compliant with both the ERD and the schema PDF (tables, columns, FKs, uniques, checks, precision). What is still missing is application behaviour, not schema.

## Next steps

1. Auth + tenant plumbing: login/logout, middleware that sets `TenantContext` from the authenticated user and clears it per request, plus tenant-aware route model binding and policies.
2. RLS as defense in depth: once the middleware exists, add policies for every tenant-scoped table and keep `TenantContext` as the only place that sets `app.tenant_id`.
3. Feature modules in dependency order: master data (products, units, suppliers, customers) → inventory (warehouses, batches, movements, opname) → purchasing/consignment → sales/prescriptions/shifts → finance (journals, receivables) → HR/payroll/reports.
4. Seeders/factories: master data plus RBAC roles/permissions; add factories for core models as module tests need them.
5. Tests: tenant-isolation feature tests, negative tests for CHECK constraints, and per-module HTTP tests; keep `SiaSchemaTest` green.
6. Frontend: only after the first modules have routes/controllers; build in Sail (`npm install`, then `npm run build`).

## Docs & conventions

- `CLAUDE.md` holds the full Boost-generated Laravel/PHP/Testing conventions; follow it. It references `.ai/rules`, which does not exist in this repo.
- Don't change dependencies or create top-level directories without approval; create docs only when asked.
