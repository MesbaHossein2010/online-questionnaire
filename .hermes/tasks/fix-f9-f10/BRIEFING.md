# Delegation — fix-f9-f10

## Specialist
Role: logic
Doctrine skill: logic-mastery

## Contract
1. **Objective:** Fix the 2 open security findings: F9 (email verification) and F10 (CSV temp file leak on exception).
2. **Output:** Write changed files to `/home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/fix-f9-f10/OUTPUT/` and run tests.
3. **Tools allowed:** terminal, read_file, patch, write_file, search_files
4. **Boundary:** Do NOT modify security middleware, headers, or CSP. Only fix the 2 specific findings.

## Project
Root: `/home/mesbahossein/workspace/online-questionnaire`

## F9 — No Email Verification (MEDIUM)
**Current state:** `Fmu` model does not implement `MustVerifyEmail`. Registration creates an FMU account without proving email ownership. Dashboard is accessible immediately after registration.

**Fix:**
1. Add `MustVerifyEmail` interface to `Fmu` model
2. Add `email_verified_at` column to the `fmu`s table (migration)
3. In `AuthController::register()`, after creating the FMU, generate a verification token and send email (or store token — since no real mail server, store the token in DB and show a "verify email" prompt)
4. Gate dashboard: in `AuthController` or a middleware, check `email_verified_at` — if null, redirect to a verification page
5. Add a verification route: `GET /verify-email/{token}` → mark verified, redirect to dashboard
6. The verification page should show the token and allow re-send

**Note:** No real mail server available. Use a token-based flow:
- On register: generate random 32-byte token, hash it, store in DB
- Show the user the unhashed token (or a "verify" URL)
- On verify: hash the token, check against stored hash, mark verified

**Key files:**
- `app/Models/Fmu.php` — add `MustVerifyEmail`, add `email_verified_at` to $fillable
- `app/Http/Controllers/AuthController.php` — register + verify methods
- `routes/web.php` — add verification routes
- `database/migrations/` — new migration for `email_verified_at` column
- `resources/views/auth/verify.blade.php` — verification page

## F10 — CSV Export: Temp File Leak on Exception (MEDIUM)
**Current state:** `AnalyticsController::export()` writes CSV to `sys_get_temp_dir()` (world-readable `/tmp`). `deleteFileAfterSend()` cleans up on success. If exception fires between `fopen()` and `response()->download()`, the file leaks with form answer data.

**Fix:**
1. Use `storage/app/private` instead of `sys_get_temp_dir()`
2. Use `tempnam(storage_path('app/private'), 'form-')` for the filename
3. Wrap in `try/finally` to guarantee `unlink()` on failure

**Key file:**
- `app/Http/Controllers/AnalyticsController.php` — `export()` method

## Steps
1. Load doctrine: `logic-mastery`
2. Read `app/Models/Fmu.php` — add `MustVerifyEmail`
3. Read `app/Http/Controllers/AuthController.php` — add verify logic
4. Read `routes/web.php` — add verification routes
5. Create migration for `email_verified_at`
6. Create `resources/views/auth/verify.blade.php`
7. Read `app/Http/Controllers/AnalyticsController.php` — fix `export()` with `storage/app/private` + `try/finally`
8. Run: `php artisan migrate` (apply new migration)
9. Run: `php artisan test`
10. Run: `python3 tests/qa/smoke_test.py`
11. Write summary to OUTPUT/test-results.md

## Verification
Master will re-run tests and check git diff.
