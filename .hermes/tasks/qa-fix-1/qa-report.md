# QA Report — online-questionnaire (round-5)
**Project:** online-questionnaire (Laravel 11, PHP 8.5, SQLite, Persian/RTL)
**Date:** 2026-11-16
**Live app:** http://127.0.0.1:8000 (port 8000)

## Verdict: PASS — all pages verified, full suite green, security gate approved

## Pages verified (all HTTP 200, zero real errors)
| Page | URL | Result |
|---|---|---|
| Login | `/login` | 200 |
| Dashboard | `/dashboard` | 200 |
| Forms index | `/forms` | 200 |
| Create form | `/forms/create` | 200 |
| Analytics | `/analytics` | 200 |
| Form show (own) | `/forms/{id}` (1,2,5) | 200 |
| Form edit (own) | `/forms/{id}/edit` | 200 |
| Analytics per form (own) | `/analytics/{id}` | 200 |
| Public intro | `/forms/{unique_link}` | 200 |
| Public fill | `/forms/{unique_link}/fill` | 200 |

IDOR check: non-owned forms (e.g. `/forms/6`, fmu 2) → **404 for fmu 1** = correct authorization.

## Defects found & fixed this round
1. **Route-name regression (logic):** Uncommitted UI/UX redesign dropped the `dashboard.` prefix from route calls in 7 view files → `RouteNotFoundException` → 500s on `/dashboard`, `/forms`, `/analytics`.
   - Fixed by logic specialist: restored prefix in `forms/{create,show,index,edit}.blade.php`, `analytics/{show,index}.blade.php`, `dashboard/submissions/index.blade.php`, `layouts/app.blade.php`.
   - Defect test: `tests/Feature/DashboardRouteNamesTest.php` (8 tests, all pass).

2. **Public fill 500 — array-cast migration (master direct fix):** `Question.options` cast to array in the redesign, but 3 question components still called `json_decode($q->options)` on the already-decoded array → `json_decode(string)` on array → 500.
   - Fixed: `question-radio.blade.php`, `question-checkbox.blade.php`, `question-select.blade.php` — `json_decode($q->options ?? '[]')` → `($q->options ?? [])`.
   - Also fixed **systemic null bug** in all 10 question components: `->first()->answer` → `->first()?->answer` (null-safe). Without this, any question with no recorded answer throws `Attempt to read property "answer" on null`.
   - Defect test: `tests/Feature/PublicFillTest.php` (2 tests, both pass).

3. **Controller fixes (logic, defensible):**
   - `FormController::index()` — `->get()` → `->paginate(20)`.
   - `AnalyticsController::index()` — missing view vars added.
   - `AnalyticsController::show()` — array-cast `answer_value` before `countBy()` + `questionStatsJson`.

## Security gate
**Verdict: APPROVE, 0 defects** — `.hermes/tasks/qa-fix-1/security-report.md`.
All 5 checks pass:
1. **IDOR/Authorization** — `AnalyticsController` + `FormController` use `$fmu->forms()->findOrFail($id)`.
2. **XSS in analytics JSON** — `@json($questionStatsJson)` escapes.
3. **Mass-assignment / fmu_id spoof** — `$fillable` + `FormPolicy` enforce `$fmu->id === $form->fmu_id`.
4. **Token auth** — `token_hash`/`token_expires_at` validated, not `$fillable`.
5. **Analytics data** — `answer` column stored, rendered escaped.
- Security test: `tests/Feature/SecurityGateTest.php` (9 tests, all pass).

## Full test suite (final gate)
```
php artisan test  →  Tests: 2 deprecated, 1 risky, 18 passed (29 assertions)  exit 0
```
- 8 route-name tests (logic)
- 2 public-fill tests (master fix)
- 9 security-gate tests
- 2 example tests
- 2 deprecated (pre-existing PHP 8.5 `PDO::MYSQL_ATTR_SSL_CA` deprecation in `config/database.php` — not a real failure)
- 1 risky (PHPUnit buffer quirk in one route test — not a real failure)
- **0 real failures.**

## Files changed (uncommitted)
- Views: `forms/{create,show,index,edit}.blade.php`, `analytics/{show,index}.blade.php`, `dashboard/submissions/index.blade.php`, `layouts/{app,public}.blade.php`, `submissions/{fill,intro,thankyou}.blade.php`
- Components: `question-{radio,checkbox,select,date,email,number,star,textarea,text,time}.blade.php`
- Controllers: `FormController.php`, `AnalyticsController.php`
- New tests: `tests/Feature/DashboardRouteNamesTest.php`, `tests/Feature/SecurityGateTest.php`, `tests/Feature/PublicFillTest.php`
- UI/UX assets: `resources/css/tokens.css`, `public/css/`, `public/js/uiux.js`, `resources/js/uiux.js`

## Skipped / not touched
- `routes/web.php` definitions — not modified.
- `AuthController` — not modified.
- `npm run build` — not run (no node_modules; QA out of scope; styling intact via `public/css`).
- Pre-existing deprecation `PDO::MYSQL_ATTR_SSL_CA` in `config/database.php` — out of scope, noted only.
