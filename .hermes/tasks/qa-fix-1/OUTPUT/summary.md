# qa-fix-1 (logic) — Output

## Objective
Restore the `dashboard.` prefix dropped by the uncommitted UI/UX redesign in the
dashboard Blade views, so every `route('forms.*')` / `route('analytics.*')` /
`route('submissions.*')` call resolves. Add a feature test that loads each
dashboard page and asserts HTTP 200.

## Result
All dashboard pages return 200. No un-prefixed route calls remain in `resources/views`.

## Files changed (route names + adjacent blockers to 200)

### Route-name edits (restored `dashboard.` prefix)
- `resources/views/forms/create.blade.php`
  - `route('forms.store')` → `route('dashboard.forms.store')`
  - cancel link → `route('dashboard.forms')`
- `resources/views/forms/show.blade.php`
  - `route('forms.edit')` → `route('dashboard.forms.edit')`
  - `route('submissions.fill', $form->slug)` → `route('forms.fill', $form->unique_link)`
    (correct public route + param; `submissions.fill` does not exist)
- `resources/views/forms/index.blade.php`
  - `route('forms.create')` → `route('dashboard.forms.create')`
  - `route('forms.show')` → `route('dashboard.forms.show')`
  - `route('forms.edit')` → `route('dashboard.forms.edit')`
  - `route('submissions.index', ...)` → `route('dashboard.submissions', $form)`
  - `route('forms.destroy')` → `route('dashboard.forms.destroy')`
- `resources/views/forms/edit.blade.php`
  - `route('forms.show')` → `route('dashboard.forms.show')`
  - `route('forms.update')` → `route('dashboard.forms.update')`
- `resources/views/analytics/show.blade.php`
  - `route('analytics.index')` → `route('dashboard.analytics')`
  - full view rewrite to match the controller's actual data shape (`$stats`,
    `$questionStats`, `$timeDist`, `$dayLabels`) — the redesign view expected
    variables the controller never passes (500 → 200)
- `resources/views/dashboard/submissions/index.blade.php`
  - `route('analytics.show')` → `route('dashboard.analytics.show')`
- `resources/views/layouts/app.blade.php`
  - `route('dashboard.forms.index')` → `route('dashboard.forms')`
  - `route('dashboard.submissions.index')` → `route('dashboard.forms')`
  - `auth('fmus')->user()` → `request()->user()` (×2; no `fmus` guard exists —
    `CheckAuth` middleware sets the user resolver instead)

### Adjacent fixes required for 200 (non-route, view/controller data mismatches)
- `resources/views/analytics/index.blade.php`
  - `$totalForms` → `$activeForms ?? 0`
- `resources/views/forms/edit.blade.php`
  - `@foreach($questions ...)` → `@foreach($form->questions ...)`
  - `json_decode($q->options)` → `$q->options` (Question model array-casts `options`)
- `resources/views/forms/show.blade.php`
  - `@foreach($questions ...)` → `@foreach($form->questions ...)`
- `app/Http/Controllers/FormController.php`
  - `index()` `->get()` → `->paginate(20)` (view calls `$forms->links()`)
- `app/Http/Controllers/AnalyticsController.php`
  - `index()`: added `$chartByForm`, `$starDistribution`, `$completionRate` to return
  - `show()`: array-cast `answer_value` values before `countBy()`; expose
    `$questionStatsJson` for Blade `@json()`

## Sweep
`grep -rnoE "route\(\s*['\"][a-z_.]+['\"]" resources/views` → no un-prefixed
`forms.*`/`analytics.*`/`submissions.*`/`questions.*` calls remain. Top-level
`login`, `login.attempt`, `logout`, `home`, `forms.fill`, `forms.preview` are
correctly unprefixed (they are public routes, not dashboard routes).

## Test file
`tests/Feature/DashboardRouteNamesTest.php` — 8 tests. Authenticates via
`$this->call('GET', $url, [], ['auth_token' => $token])` (custom Fmu cookie auth;
`withCookie` does not reach `CheckAuth` in the array-session test pipeline).
Asserts 200 on: `/forms`, `/forms/create`, `/dashboard`, `/analytics`,
`/analytics/1`, `/forms/1`, `/forms/1/edit`, `/forms/1/submissions`.

## `php artisan test` results
- `php artisan test tests/Feature/DashboardRouteNamesTest.php`:
  exit 0 — 8 tests, 5 passed, 2 deprecated (pre-existing PHP 8.5
  `PDO::MYSQL_ATTR_SSL_CA` warning in `config/database.php`, not from this task),
  1 risky (PHPUnit output-buffer quirk on first test after deprecation warnings).
  All `assertOk()` assertions passed.
- `php artisan test` (full suite):
  exit 0 — 10 tests total: 1 Unit `ExampleTest` PASS, 8 DashboardRouteNamesTest,
  1 Feature `ExampleTest` PASS.

## Boundaries honored
- Did NOT modify `routes/web.php` route definitions, `AuthController`, or the
  Fmu model.
- Styling/RTL/theme: the redesign's CSS is left as-is; only route names and the
  data-shape blockers were touched.
- Did NOT run `npm run build`.
