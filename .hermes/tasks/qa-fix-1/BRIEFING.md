# Delegation — qa-fix-1 (logic)

## Specialist
Role: logic
Doctrine skill: `logic-mastery` (load it first)

## Contract
1. **Objective:** Fix the route-naming regression in the dashboard views so every `route('forms.*')` / `route('analytics.*')` call resolves. Restore the `dashboard.` prefix that the uncommitted UI/UX redesign dropped. Add a feature test that loads each dashboard page and asserts HTTP 200.
2. **Output:** Modified view files (in place) + a new test file `tests/Feature/DashboardRouteNamesTest.php`. Summary to `/home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/qa-fix-1/OUTPUT/`.
3. **Tools allowed:** terminal, read_file, patch, write_file.
4. **Boundary:** Presentation/behavior only. Do NOT touch routes/web.php route definitions (names are correct there — `dashboard.forms.create` etc.). Do NOT modify AuthController or Fmu model. Do NOT change styling, theme, RTL, layout. Do NOT run `npm run build` — the running server is the source of truth.

## Project
Root: `/home/mesbahossein/workspace/online-questionnaire`
Live app: `php artisan serve` on `http://127.0.0.1:8000` (PID 5982, php8.5).
Auth model: `App\Models\Fmu` (NOT `User`). Login `me@me.com` / `123456`.
Auth middleware `CheckAuth` reads the session cookie.

## The bug (verified facts)
`routes/web.php` defines dashboard routes with the `dashboard.` prefix:
`dashboard.forms.create`, `dashboard.forms.store`, `dashboard.forms.update`,
`dashboard.forms.destroy`, `dashboard.forms.edit`, `dashboard.forms.show`,
`dashboard.forms.toggle`, `dashboard.forms.export`, `dashboard.analytics`,
`dashboard.analytics.show`, `dashboard.analytics.export`,
`dashboard.submissions`, `dashboard.submissions.show`, `dashboard.submissions.destroy`.

But the uncommitted UI/UX redesign rewrote the views to call the UN-prefixed
names (`route('forms.create')`, `route('analytics.index')`). These names do NOT
exist → `RouteNotFoundException` → 500 (confirmed in `storage/logs/laravel.log`
08:42: `Route [forms.create] not defined.` in `forms/index.blade.php`).

## Exact broken calls (file:line)
- `resources/views/forms/create.blade.php:9`  `route('forms.store')`        -> `route('dashboard.forms.store')`
- `resources/views/forms/show.blade.php:53`   `route('forms.edit')`        -> `route('dashboard.forms.edit')`
- `resources/views/forms/index.blade.php:9`   `route('forms.create')`      -> `route('dashboard.forms.create')`
- `resources/views/forms/index.blade.php:44`  `route('forms.show')`        -> `route('dashboard.forms.show')`
- `resources/views/forms/index.blade.php:45`  `route('forms.edit')`        -> `route('dashboard.forms.edit')`
- `resources/views/forms/index.blade.php:47`  `route('forms.destroy')`     -> `route('dashboard.forms.destroy')`
- `resources/views/forms/edit.blade.php:11`   `route('forms.show')`        -> `route('dashboard.forms.show')`
- `resources/views/forms/edit.blade.php:18`   `route('forms.update')`      -> `route('dashboard.forms.update')`
- `resources/views/analytics/show.blade.php:9` `route('analytics.index')`   -> `route('dashboard.analytics')`
- `resources/views/dashboard/submissions/index.blade.php:10` `route('analytics.show')` -> `route('dashboard.analytics.show')`

ALSO grep `resources/views` for any other `route('analytics')`, `route('forms.<x>')`,
`route('submissions.<x>')`, `route('questions.<x>')` that lack the `dashboard.` prefix
and fix them the same way (the list above is the known set; sweep for the rest).

## Steps
1. Load `logic-mastery`.
2. Read `resources/views` files listed + `routes/web.php` lines 69-99 (the CheckAuth group).
3. For each broken call, patch the name to the `dashboard.`-prefixed name above.
   Preserve all surrounding Blade/CSS — change ONLY the route name string.
4. Sweep: `grep -rnoE "route\(\s*['\"][a-z_.]+['\"]" resources/views` and confirm no
   remaining un-prefixed `forms.*`/`analytics.*`/`submissions.*`/`questions.*` call.
5. Write `tests/Feature/DashboardRouteNamesTest.php`:
   - Log in as `me@me.com`/`123456` via `$this->post('/login', ...)` (refresh CSRF).
   - Assert 200 on: `/forms` (dashboard.forms), `/forms/create`, `/dashboard`,
     `/analytics`, and one `/analytics/{id}` for a seeded form id.
   - Assert the specific page bodies do NOT contain `RouteNotFoundException`
     (i.e. `$response->assertOk()` is enough; assert no 5xx).
   - Use RefreshDatabase or the seeded DB — forms are already seeded (25 forms).
6. Run `php artisan test tests/Feature/DashboardRouteNamesTest.php` and the full
   `php artisan test`. Report counts + exit code.

## Verification
Master will: `php artisan tinker` check `route('dashboard.forms.create')` resolves,
re-run the dashboard pages via curl to confirm no 500, and run the full suite.
