# SIA Apotek — agent notes

## Runtime & setup
- Laravel 13 (`^13.17`, repo currently on 13.44.x) / PHP 8.5 (Herd Lite on host) / Postgres 17. Host has PHP + `vendor/`; host has no Node/npm (Sail image has Node 24/npm 12). No CI workflows.
- Docker/Sail: `docker compose up -d laravel.test` (also starts `pgsql`). App: http://localhost:8081 (supervisor serves on container port 80). Compose project name: `sia-apotek-staging` (`compose.yaml`).
- DB-backed commands must run in Sail: `docker compose exec -T laravel.test php artisan ...`. Host Artisan DB commands fail because `.env` uses `DB_HOST=pgsql` (compose-network only; pgsql port not published).
- Fresh clone: run `composer install` on host before `docker compose up` (Sail build context requires `vendor/`). `.env` is gitignored/absent; set `DB_CONNECTION=pgsql`, `DB_HOST=pgsql`, `DB_PORT=5432`, DB creds, `APP_PORT=8081`, `WWWUSER`/`WWWGROUP`, then `php artisan key:generate`. Do not use `composer setup` (it copies SQLite `.env.example` and runs host `npm`/migrate).
- Frontend in Sail only (no JS lockfile): `docker compose exec -T laravel.test npm install` then `npm run build` (Vite/Tailwind v4).
- Boost MCP is host-configured (`opencode.json`, `.mcp.json` -> `php artisan boost:mcp`); DB-backed Boost tools fail on host for the same `pgsql` reason. Use Sail Artisan or `docker compose exec -T pgsql psql ...` for DB inspection.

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
