# Context — fix-f9-f10

## Current state
Laravel 11, PHP 8.5, SQLite. Persian/RTL.
Test account: me@me.com / 123456.

## F9 — Email Verification
`Fmu` model currently has no `MustVerifyEmail`, no `email_verified_at` column.
Registration creates account, user can immediately access dashboard.
No mail server — use token-based flow (store hashed token in DB, show user the verify URL).

## F10 — CSV Export
`AnalyticsController::export()` writes to `sys_get_temp_dir()` (=/tmp, world-readable).
Uses `bin2hex(random_bytes(8))` suffix (unpredictable name) but no `try/finally` cleanup.
On exception, file with answer data persists in /tmp.

## Key files
- `app/Models/Fmu.php` — add MustVerifyEmail, add email_verified_at to $fillable
- `app/Http/Controllers/AuthController.php` — add verify method, update register
- `app/Http/Controllers/AnalyticsController.php` — fix export() with storage/app/private
- `routes/web.php` — add /verify-email/{token} route
- `resources/views/auth/` — verification page
