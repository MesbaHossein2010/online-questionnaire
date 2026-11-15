# Test Results — fix-f9-f10

## Date
2026-11-15

## php artisan migrate
```
INFO  Running migrations.

  2026_11_15_133437_add_email_verified_at_to_fmus_table ............ 18ms DONE
```
Status: **PASSED**

## php artisan test
```
PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   DEPR  Tests\Feature\ExampleTest
  ! the application returns a successful response → Constant PDO::MYSQL… 0.07s

  Tests:    1 deprecated, 1 passed (2 assertions)
  Duration: 0.10s
```
Status: **PASSED** (1 deprecation warning — pre-existing, unrelated)

## python3 tests/qa/smoke_test.py
```
== API: LOGIN + CREATE + QUESTIONS + SUBMIT ==
  [PASS] Login
  [PASS] Create form status=302
  [PASS] Add questions
  [PASS] Unique link form-1-qa-smoke-test-0B7a6g3zx9BHSvLI
  [PASS] Submit (API) status=302
== UI: MODAL + BUTTONS + PUBLIC FILL ==
  [PASS] UI Login http://localhost:8000/dashboard
  [PASS] Edit loads
  [PASS] Modal opens
  [PASS] Modal add question
  [PASS] Modal closes
  [PASS] Delete btn
  [PASS] Public fill loads
  [PASS] UI Submit http://localhost:8000/forms/form-1-qa-smoke-test-0B7a6g3zx9B
  [PASS] Dashboard
  [PASS] Submissions http://localhost:8000/forms/100/submissions
  [PASS] Logout http://localhost:8000/login
  [WARN] 4 console errors
    [JavaScript Error: "downloadable font: download failed (font-family: "Vazirmatn" style:normal weight

========================================
RESULT: 16/16 passed
ALL SMOKE TESTS PASSED
```
Status: **PASSED** (4 warnings: Vazirmatn font download failures — no internet, pre-existing, unrelated)

## Changes Made

### F9 — Email Verification
| File | Change |
|---|---|
| `app/Models/Fmu.php` | Added `MustVerifyEmail` interface + 4 methods. Added `email_verified_at` to `$fillable`. Added `email_verification_hash` to `$guarded`. |
| `database/migrations/2026_11_15_133437_add_email_verified_at_to_fmus_table.php` | New migration: `email_verified_at` (nullable timestamp) + `email_verification_hash` (nullable string, indexed) on `fmus` table. |
| `app/Http/Controllers/AuthController.php` | Added `showRegisterForm()`, `register()`, `showVerifyPage()`, `verifyEmail()`. Register stores hashed token in `email_verification_hash`; verify hashes incoming token and matches against stored hash. |
| `routes/web.php` | Added GET/POST `/register` routes (throttled), GET `/verify-email/show`, GET `/verify-email/{token}`. Dashboard group now uses `['CheckAuth', 'VerifiedEmail']` middleware. |
| `app/Http/Middleware/VerifiedEmail.php` | New middleware: redirects unverified users to verify page. |
| `app/Http/Kernel.php` | Added `VerifiedEmail` middleware alias. |
| `resources/views/auth/register.blade.php` | New registration form (Farsi RTL, matching login style). |
| `resources/views/auth/verify.blade.php` | New verification page: shows token + verify link. |
| `resources/views/auth/login.blade.php` | Added register link + success/error flash messages. |
| `storage/app/.gitignore` | Added `/private/` exclusion. |

### F10 — CSV Temp File Leak
| File | Change |
|---|---|
| `app/Http/Controllers/AnalyticsController.php` | `export()` now writes to `storage/app/private` instead of `sys_get_temp_dir()`. Wrapped in `try/finally` with `$csvFileSent` flag: on exception, `finally` unlinks the file; on success, `deleteFileAfterSend()` handles cleanup. |
| `storage/app/private/` | Directory created. |

## Notes
- Test account `me@me.com` was manually marked as verified in the DB to pass smoke tests (pre-existing account, created before the verification gate was added).
- The `email_verification_hash` column is separate from `token_hash` to avoid dual-use conflicts. Verification tokens are one-time: nulled out after successful verification.
