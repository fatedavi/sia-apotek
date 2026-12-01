# SIA Apotek — agent notes

## Runtime

- Laravel 13 / PHP 8.5. Host has no PHP/Composer; run everything in Sail: `docker compose up -d laravel.test`, then `docker compose exec -T laravel.test php artisan ...`. Check installed package versions with `composer show --direct` inside the container before relying on APIs.
- App is exposed on `localhost:8081`; Postgres service is `pgsql` (internal 5432, not published). Migrations use `jsonb`, so keep `DB_CONNECTION=pgsql` / `DB_HOST=pgsql`.
- `.env` is gitignored and missing on a fresh clone. Create it with `APP_ENV=local`, `APP_DEBUG=true`, pgsql DB values, then `docker compose exec -T laravel.test php artisan key:generate`. Don't rely on `composer setup` (copies SQLite `.env.example`); tracked `.env]` sample wrongly says MySQL.
- `opencode.json` / `.mcp.json` start Boost MCP via host `php artisan boost:mcp`, but host PHP is unavailable here, so don't count on Boost tools in OpenCode. Boost Artisan commands only register when `APP_ENV=local` or `APP_DEBUG=true`.

## Verify

- Full dev stack: `docker compose exec -T laravel.test composer dev` (Laravel 13 `php artisan dev`: server, queue, Pail, Vite); `composer test` clears config then runs PHPUnit.
- Focus tests: `docker compose exec -T laravel.test php artisan test --compact <path> --filter=<name>`. After PHP edits: `docker compose exec -T laravel.test vendor/bin/pint --dirty --format agent`.
- Migration check (read-only): `docker compose exec -T laravel.test php artisan migrate:status` — no `Pending` rows means all applied; `docker compose exec -T laravel.test php artisan db:show --counts` sanity-checks tables/rows. Apply pending with `docker compose exec -T laravel.test php artisan migrate --force`.
- `phpunit.xml` forces `APP_ENV=testing` and `DB_DATABASE=testing`. Current example tests don't touch DB; `RefreshDatabase` tests need a separate `testing` Postgres database — it is not created by the migrations above.

## Code & schema

- App is still a skeleton: only route is `/` (welcome view); only model is `User`. Domain work is in `database/migrations/2026_12_01_*` and `app/Support/SiaSchema.php`.
- Schema spec is the gitignored `SIA Apotek Ringkasan Database (Teks Ringkas untuk AI).pdf` (~120 business tables); `README.md` is stock Laravel boilerplate. `SiaSchema::columns()` supplies shared columns (`tenant_id`, optional nullable `branch_id`, audit fields) and `SiaSchema::unique()` scopes uniqueness by tenant; global/`branches` tables skip `branch_id`. All FKs are in final `2026_12_01_000008_add_sia_foreign_keys`.
- `CLAUDE.md` has the full Boost-generated conventions. Don't change dependencies or create top-level directories without approval; create docs only when asked.
