# AGENTS.md

Laravel 12 starter template (Sneat Bootstrap 5 admin theme) with service-repository pattern, RBAC, and audit trail. Single app — no monorepo. PHP 8.2+, Pest 3, Vite 7, jQuery/Bootstrap 5 (no SPA framework).

## Commands

```bash
composer install && npm install     # setup
php artisan key:generate            # once after cloning
php artisan migrate:fresh --seed    # seeders: roles, menus, users, settings
composer dev                        # serve + queue + pail logs + vite (concurrently)

composer test                       # = php artisan config:clear && php artisan test
php artisan test tests/Feature/X.php  # single test file
php artisan pest:test Feature/XT      # create a test (--unit for Unit/)
npm run build                        # vite build (also: npm run dev)
vendor/bin/pint                      # formatter — see warning below
```

- `composer test` clears cached config first; bare `php artisan test` can fail if config is cached. Use `composer test` as the verification step.
- No CI workflows exist (`.github/` only has FUNDING.yml) — local tests are the only gate. There are no lint/typecheck scripts for JS; ESLint/Prettier deps in `package.json` are unused leftovers.
- **Never run Pint repo-wide**: the codebase is not Pint-clean (`pint --test` fails on ~57 files) and it has no `pint.json`. A repo-wide run creates a massive unrelated diff. Match surrounding style manually.
- Tests use SQLite `:memory:` via `phpunit.xml` — no external services needed.

## Test quirks

- **Pre-existing failure**: `tests/Feature/UserPostTest.php > admin can create a user` asserts `email => 'coftrace'` but the posted `coftrace@gmail.com` is stored unchanged. Suite is 14 passed / 1 failed out of the box; don't chase it as your regression.
- Any test that renders a full page (e.g. `PermissionPestTest`) needs built assets (`npm run build`), or it throws `ViteManifestNotFoundException`. `public/build` is gitignored — fresh checkouts must build first.
- Roles/menus in tests: use `Role::firstOrCreate(['slug' => ...])`; `super-admin` bypasses all permission checks via `Gate::before`.

## `php artisan make:feature` (scaffold CRUD)

`make:feature Product` or `make:feature Admin/Product` generates: contract, repository, service, controller, request, 4 Blade views — and auto-inserts the container binding into `AppServiceProvider::register()` plus a `Route::resource` (with `check.permission:...` middleware) before the last `});` in `routes/web.php`. Verify both insertions landed correctly.

**It does NOT generate the model or migration** (`DEVELOPMENT_GUIDE.md` §1 claims otherwise — stale). Run `php artisan make:model Product -m` yourself; the generated repository type-hints `App\Models\{Feature}`. Then:

1. Define migration columns; add `LogsActivity` trait + `$fillable`/`$casts` to the model.
2. Fill in the generated `Request::rules()` and replace the stub views (they assume a single `name` column, marked with TODO comments; flash messages are Indonesian — match the module's existing language).
3. Seed a `menus` row with slug `{slug}.index` (`database/seeders/RoleAndMenuSeeder.php`, then `php artisan db:seed --class=RoleAndMenuSeeder`) and grant role permissions — otherwise the route 403s and the sidebar entry is hidden.

## Architecture & wiring

- **Layers**: Controller → `app/Services` (business logic) → `app/Repositories` (extends `BaseRepository`) behind a contract in `app/Contracts/Repositories` (no `Interface` suffix). Contracts are bound **manually** in `AppServiceProvider::register()` — there is no auto-discovery (the generator edits the provider for you).
- **RBAC**: `check.permission:{route-suffix}` middleware (alias in `bootstrap/app.php`) maps route-name suffixes to create/read/update/delete and **fails closed** (403 for unmapped suffixes — new action names must be added to its `$actionMap`/`$routeNameMap`). Sidebar comes from a `View::composer('*')` reading the role↔menu pivot (`can_read`).
- **Audit**: add `App\Traits\LogsActivity` to models for before/after activity logging.
- **Global helpers** (autoloaded via composer.json `files`): `SettingHelper`, `ViewConfigHelper` (aliased as `Helper`), plus `get_setting()` and the `@setting` Blade directive.
- **Alerts**: `->with('success', ...)` from controllers triggers toastr; AJAX flows use `window.AlertHandler.confirm(...)` / `AlertHandler.handle(response)` (see `ALERT_SYSTEM_GUIDE.md`).
- **API**: return `App\Helpers\ResponseHelper::success/error` (`{success, message, data}` envelope). `bootstrap/app.php` auto-converts exceptions to JSON for `api/*`/`expectsJson`. Swagger annotations live on API controllers (`php artisan l5-swagger:generate`).

## Frontend

- Vite inputs are globbed from `resources/assets/**` (Sneat template) plus an explicit entry for `resources/js/laravel-user-management.js`. Page-level JS goes in `resources/assets/js/*.js` and is referenced from Blade as `@vite(['resources/assets/js/x.js'])`.
- Layout is `layouts/layoutMaster`; feature pages live in `resources/views/pages/{feature}/`.
- Build artifacts (`public/build`), `vendor/`, `node_modules/` are gitignored — never commit them.
