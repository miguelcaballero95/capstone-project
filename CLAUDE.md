# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project

StallSpot: a marketplace where **organizers** publish events with stands and **vendors** apply for stands. Laravel 13 + Inertia 3 + React 19 (TypeScript, Tailwind 4, shadcn/base-ui), Pest 5 for tests.

## Run everything through Laravel Sail

The app runs in Docker via Sail. **Never run `php`, `composer`, `npm`, or `npx` directly on the host — prefix with `sail`** (`vendor/bin/sail` if the alias isn't set):

```bash
sail up -d                        # start containers (app on :80, Vite on :5173)
sail composer dev                 # artisan dev (server + queue + vite)
sail artisan migrate --seed
sail artisan tinker
sail npm install
sail npm run dev                  # vp dev (Vite+)
sail npm run build
```

### Tests, lint, types

```bash
sail artisan test                                   # all suites (Unit, Feature, Browser)
sail artisan test --testsuite=Feature
sail artisan test tests/Feature/EventCreateTest.php
sail artisan test --filter="loads the home page"    # single test by name
sail composer lint                # Pint (fixes)
sail composer lint:check          # Pint (check only)
sail composer types:check         # PHPStan/Larastan level 7
sail npm run check                # vp check: lint + fmt (typeAware, denyWarnings)
sail npm run check:fix
sail npm run types:check          # tsc --noEmit
sail composer ci:check            # what CI runs: npm check + tsc + (pint + phpstan + tests)
```

- `sail composer test` runs Pint check + PHPStan + `artisan test` together.
- Browser tests (`tests/Browser`, Pest browser plugin / Playwright) need Chromium: `sail npx playwright install chromium`. Screenshots land in `tests/Browser/Screenshots` (gitignored).
- Tests use in-memory SQLite and `RefreshDatabase` for all suites (configured in `phpunit.xml` and `tests/Pest.php`). `tests/Pest.php` also holds shared helpers like `createEventTest()`.

## Architecture

**Inertia monolith, no separate API.** Controllers return `inertia('path/name', props)`; page components live in `resources/js/pages/<path>/<name>.tsx`. Routes are all in `routes/web.php` (guest group, auth group).

**Roles drive everything.** `users.role` is `'organizer'` or `'vendor'` (plain string, no enum). Same route often renders different pages by role, e.g. `EventController@index` renders `events/organizer/index` or `events/vendor/index`. Pages are split into `organizer/` and `vendor/` subfolders accordingly.

**Domain model:** `User` → hasMany `Event` (organizer) → hasMany `Stand` → hasMany `Application` (also belongsTo vendor `User`). Application `status` is a string; `pending` is the only editable/deletable state. `App\EventCategory` and `App\OntarioCity` are backed enums (live in `app/`, not `app/Enums`).

**Authorization** is in `app/Policies` (`EventPolicy`, `ApplicationPolicy`), applied via `Gate::authorize(...)` in controllers and `->can(...)` on routes. Policies encode role + ownership + status rules; update them when adding actions.

**Frontend layouts are chosen centrally** in `resources/js/app.tsx` by page-name prefix (`auth/` → AuthLayout, `applications/` → nested AppLayout + ApplicationsLayout, `home/index` → none, default AppLayout). Don't set layouts per page.

**Wayfinder:** `resources/js/routes`, `resources/js/actions`, `resources/js/wayfinder` are generated from Laravel routes/controllers (gitignored). Import typed route helpers from there instead of hardcoding URLs; they regenerate via the Vite plugin during `dev`/`build` (or `sail artisan wayfinder:generate`). After adding or renaming routes/controller methods, regenerate before running `types:check`.

**UI:** `resources/js/components/ui/*` is shadcn-generated (excluded from lint/format; don't hand-edit style). Feature components are grouped by domain (`components/events`, `components/applications`, `components/home`, `components/shared`). React Compiler is enabled via Babel in `vite.config.ts`.

## Conventions

- PHP: Pint (`pint.json`); PHPStan level 7, so relationship methods need generic docblocks (`@return HasMany<Stand, $this>`) and models use `#[Fillable([...])]` attributes rather than `$fillable`.
- TS/React: 4-space indent, single quotes, Tailwind class sorting (Vite+ `fmt` config in `vite.config.ts`).
- Browser tests target elements with `data-test` selectors (`click('@header-login-link')`); keep those attributes when editing components.
- Commits: Conventional Commits.
