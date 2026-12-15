# SIA Apotek — agent notes

## Runtime & setup
- Laravel 13 (`^13.17`, repo currently on 13.44.x) / PHP 8.5 (Herd Lite on host) / Postgres 17. Host has PHP + `vendor/`; host has no Node/npm (Sail image has Node 24/npm 12). No CI workflows.
- Docker/Sail: `docker compose up -d laravel.test` (also starts `pgsql`). App: http://localhost:8081 (supervisor serves on container port 80). Compose project name: `sia-apotek-staging` (`compose.yaml`).
- DB-backed commands must run in Sail: `docker compose exec -T laravel.test php artisan ...`. Host Artisan DB commands fail because `.env` uses `DB_HOST=pgsql` (compose-network only; pgsql port not published).
- Fresh clone: run `composer install` on host before `docker compose up` (Sail build context requires `vendor/`). `.env` is gitignored/absent; set `DB_CONNECTION=pgsql`, `DB_HOST=pgsql`, `DB_PORT=5432`, DB creds, `APP_PORT=8081`, `WWWUSER`/`WWWGROUP`, then `php artisan key:generate`. Do not use `composer setup` (it copies SQLite `.env.example` and runs host `npm`/migrate).
- Frontend in Sail only (no JS lockfile): `docker compose exec -T laravel.test npm install` then `npm run build` (Vite/Tailwind v4).
- Boost MCP is host-configured (`opencode.json`, `.mcp.json` -> `php artisan boost:mcp`); DB-backed Boost tools fail on host for the same `pgsql` reason. Use Sail Artisan or `docker compose exec -T pgsql psql ...` for DB inspection.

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
- DB-free test on host: `php artisan test --compact tests/Unit/ExampleTest.php` (or `--filter=<name>`). Any test touching DB must run in Sail.
- `phpunit.xml` forces `APP_ENV=testing`, `DB_DATABASE=testing`, and clears `DB_URL`; the `testing` DB is not auto-created. Create once: `docker compose exec -T pgsql sh -lc 'psql -U "$POSTGRES_USER" -d postgres -c "CREATE DATABASE testing;"'`
- DB/schema tests using `RefreshDatabase` and/or Postgres catalog queries (`pg_constraint`/`information_schema`) run in Sail only, after the `testing` DB exists.
- After PHP edits: `vendor/bin/pint --dirty --format agent`.
- Schema check (read-only): `docker compose exec -T laravel.test php artisan migrate:status` and `... php artisan db:show --counts`. Apply with `... php artisan migrate --force`.

## Code & schema (current state)
- Only route is `/` (`routes/web.php`). Domain schema is currently stripped to Laravel defaults: migrations are only `database/migrations/0001_01_01_000000_create_users_table.php`, `..._000001_create_cache_table.php`, `..._000002_create_jobs_table.php`; model is `app/Models/User.php` only.
- `DatabaseSeeder` creates a default `test@example.com` user; `UserFactory` is default. There are no domain models/factories/seeders and no `app/Support/` classes.
- v1 domain artifacts are removed (including `SiaSchema`/`SiaRelations`/`SiaChecks`/`TenantContext`/`BelongsToTenant` and `tests/Feature/SiaSchemaTest.php`); do not reintroduce them unless rebuilding the domain schema.
- Specs/ERD PDFs and `erd_sia_v2.md` / `erd_sia_v3.md` are gitignored design refs (present locally, not implemented).

## Planned options (not implemented — no schema/tables yet)
- Target spec is `erd_sia_v3.md` (34 tables, 7 fitur). Do not implement v3 or add tables unless explicitly requested. See `docs/erd-v2-gap.md` for v1/v2/v3 delta and v3 behavior notes.
- v3 target has no PO, no delivery/in-transit tracking, and no return tables. v3 target behavior: `purchases.status=pending|posted|void` (`pending` = not posted to stock, `posted` = received to stock with `received_date`); mistakes handled by `void` (compensating movement), not partial returns. Hutang = `purchases.total_amount - paid_amount` (posted).
- If **returns** are needed later (additive, new tables only; do NOT model partial/repeated returns as only a varchar status): add `sale_returns`+`sale_return_items` and/or `purchase_returns`+`purchase_return_items`. Sale return items must reference the originating FEFO `stock_movements` row (`sale_out`, `ref_type='sale_items'`) / batch (v3 has no `sale_item_batches`); post via compensating movements (`sale_return_in` / `purchase_return_out`), keep ledgers append-only. Purchase returns need an AP-settlement decision (v2 used `settlement_type` offset_payable/refund_cash/credit_note). Decide partial/full, `restock_action`, refund/offset flow, and permissions before coding.
- If **PO / partial delivery / in-delivery** is needed later: minimal now = separate `purchases` per receipt (no tracking table). Proper additive option = `purchase_orders`+`purchase_order_items` + nullable `purchases.purchase_order_id` (PO states like draft/sent/partial/received/closed). A separate GRN/receiving-doc design is a larger redesign because v3 posts stock on purchase `posted`.
- Any future schema change should be applied as one coherent package (migrations + support/classes + models + tests + this file). Do not create v3 until requested.

## References
- `CLAUDE.md` contains Boost-generated Laravel/PHP/testing conventions; follow it. It references `.ai/rules`, which does not exist in this repo.
- `README.md` is stock Laravel boilerplate (not project-specific).
- `docs/erd-v2-gap.md` — verified v1/v2/v3 schema gap summary; `erd_sia_v3.md` is the selected target spec (not implemented).
