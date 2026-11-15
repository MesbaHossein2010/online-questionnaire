# Phase 1 — Data Layer: Test Results

Date: 2026-11-15
Server: localhost:8000
Account: me@me.com

## php artisan test
```
PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   DEPR  Tests\Feature\ExampleTest
  ! the application returns a successful response → Constant PDO::MYSQL… 0.07s

  Tests:    1 deprecated, 1 passed (2 assertions)
  Duration: 0.10s
```
Note: DEPR is a pre-existing PHPUnit deprecation (PDO::MYSQL constant deprecation in PHP 8.4+). Not a failure.

## python3 tests/qa/smoke_test.py
```
== API: LOGIN + CREATE + QUESTIONS + SUBMIT ==
  [PASS] Login
  [PASS] Create form status=302
  [PASS] Add questions
  [PASS] Unique link form-1-qa-smoke-test-1oxbWHAlCOFscH5y
  [PASS] Submit (API) status=302
== UI: MODAL + BUTTONS + PUBLIC FILL ==
  [PASS] UI Login http://localhost:8000/dashboard
  [PASS] Edit loads
  [PASS] Modal opens
  [PASS] Modal add question
  [PASS] Modal closes
  [PASS] Delete btn
  [PASS] Public fill loads
  [PASS] UI Submit http://localhost:8000/forms/form-1-qa-smoke-test-1oxbWHAlCOF
  [PASS] Dashboard
  [PASS] Submissions http://localhost:8000/forms/104/submissions
  [PASS] Logout http://localhost:8000/login

RESULT: 16/16 passed
ALL SMOKE TESTS PASSED
```

## Changes Summary

### 1. Remove register/verify-email (FMUs admin-only)
- Deleted: `resources/views/auth/register.blade.php`
- Deleted: `resources/views/auth/verify-email.blade.php`
- Deleted: `resources/views/auth/verify.blade.php`
- Deleted: `app/Http/Middleware/VerifiedEmail.php`
- Removed `register` and `verify-email` routes from `routes/web.php`
- Removed `register`, `showRegisterForm`, `showVerifyPage`, `verifyEmail` methods from `AuthController.php`
- Removed `MustVerifyEmail` interface + `email_verified_at` from `Fmu.php` fillable
- Removed `VerifiedEmail` alias from `app/Http/Kernel.php`
- Removed `route('register')` link from `login.blade.php`

### 2. Metadata JSON capture on form open
- Added `SubmissionController::captureMeta()` — creates a submission with `completed=no`, `progress=0` and stores metadata JSON in `meta` column
- Route: `POST /forms/{unique_link}/capture-meta` (public, rate-limited `throttle:public-form-view`)
- `publicSubmit` now reads `$_POST['_meta']` and stores it in `meta` column

### 3. Completion tracking + progress column
- Migration: `2026_11_15_132207_add_progress_to_submissions_table.php` — adds `progress` INTEGER nullable
- `Submission` model: added `progress` to `$fillable`
- `publicSubmit`: calculates progress % on each submission, stores `completed` + `progress`
- `SubmissionFactory`: added `progress => 0`

### 4. Enable/disable toggle
- `FormController::toggle(string $id)` — flips `is_active` on form
- Route: `PATCH /forms/{id}/toggle` (CheckAuth middleware)

### 5. CSV export
- `FormController::exportCsv(string $id)` — streams CSV with UTF-8 BOM
- Columns: submission fields + all question answers
- Route: `GET /forms/{id}/export` (CheckAuth middleware)

### 6. Migrations
- `php artisan migrate` — ran successfully (added `progress` column)
