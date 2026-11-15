# Final Security Gate — Audit Report
**Project:** online-questionnaire (Laravel 11)
**Date:** 2026-11-15
**Scope:** Verify 12 prior findings against current code (commit e9dcd1b + a926db8)
**Mode:** Diff-based — code-only, no execution

---

## Verdict: REFUSE

5 of 12 prior findings remain open.

---

## Finding-by-Finding Status

| ID | Prior Finding | Status | Evidence |
|----|---------------|--------|----------|
| F1 | APP_DEBUG=true exposes stack traces | **FIXED** | `.env:4` → `APP_DEBUG=false`; `config/app.php` default `false` |
| F2 | XSS via `strip_tags()` in SubmissionController | **FIXED** | `sanitizeAnswer()` now uses `htmlspecialchars(ENT_QUOTES, UTF-8)` for text/textarea/email/radio/select/checkbox types; all view templates use `{{ }}` (escaped) Blade rendering |
| F3 | Session cookie missing `secure` flag | **FIXED** | `.env` → `SESSION_SECURE_COOKIE=true`; `config/session.php` `secure` reads env; `http_only=true`; `same_site=lax` |
| F4 | Missing CSP, HSTS, Permissions-Policy | **FIXED** | `SecurityHeaders.php` now emits CSP (`default-src 'self'` + `script-src 'self'` + `style-src 'self' 'unsafe-inline'` + `font-src` + `img-src` + `connect-src` + `frame-ancestors` + `base-uri` + `form-action` + `object-src`), HSTS (conditional on HTTPS), expanded Permissions-Policy (camera, microphone, geolocation, payment, usb, fullscreen, accelerometer, gyroscope, magnetometer, clipboard-read, clipboard-write) |
| F5 | No rate limiting on public form view/fill routes | **FIXED** | `routes/web.php` → `throttle:public-form-view` (120/min per IP) on `GET /forms/{unique_link}` and `GET /forms/{unique_link}/fill`; `AppServiceProvider` registers `public-form-view` limiter |
| F6 | `X-XSS-Protection` set to `0` | **FIXED** | `SecurityHeaders.php` → `X-XSS-Protection: 1; mode=block` |
| F7 | CheckAuth middleware logs token prefix | **FIXED** | `CheckAuth.php` no longer calls `Log::info('CheckAuth token', …)`; log line removed (commit e9dcd1b diff: −3 lines) |
| F8 | Auth cookie not HttpOnly / no SameSite | **FIXED** | `AuthController::login()` → `cookie('auth_token', …, true, true, true, 'lax')` — HttpOnly=true, secure reads `config('session.secure')` (=true), SameSite=Lax |
| F9 | No email verification enforcement | **OPEN** | No `MustVerifyEmail` interface on `Fmu` model; no email verification routes; registration assigns FMU without verifying email ownership |
| F10 | CSV export uses `sys_get_temp_dir()` with predictable filename | **OPEN** | `AnalyticsController::export()` still uses `sys_get_temp_dir() . '/form-' . $id . '-' . $suffix . '.csv'`. The `$suffix` is now `bin2hex(random_bytes(8))` (commit e9dcd1b), which makes the filename unpredictable — **partially mitigated** but file still written to world-readable `/tmp`. `response()->download(…)->deleteFileAfterSend()` ensures cleanup on success, but on exception the file leaks. Also `storage/app/private` is the Laravel-recommended pattern. |
| F11 | `fmu_id` fillable in `Form` model (mass assignment vector) | **FIXED** | `Form::$guarded` now includes `fmu_id` alongside `id` |
| F12 | `Fmu` model token fields not in guarded | **FIXED / NO ACTION NEEDED** | `Fmu::$guarded` = `['token_hash', 'token_expires_at']`; password not in fillable; well-implemented |

---

## Open Findings (Must Fix Before Production)

### F9 — No Email Verification (MEDIUM)
- **File:** `app/Models/Fmu.php`, `routes/web.php`
- **Risk:** Account creation assigns FMU without proving email ownership. Attacker registers with victim's email and gains dashboard access if victim's password is weak/compromised.
- **Fix:** Implement `MustVerifyEmail` on `Fmu` model. Add `Laravel\Sanctum`-style email verification or custom token flow. Gate dashboard access on `email_verified_at` column.

### F10 — CSV Export: World-Readable Temp File + No Cleanup on Exception (MEDIUM)
- **File:** `app/Http/Controllers/AnalyticsController.php:150-165`
- **Current state:** `sys_get_temp_dir() . '/form-' . $id . '-' . bin2hex(random_bytes(8)) . '.csv'`
- **Mitigation present:** filename is now unpredictable (random hex suffix); `deleteFileAfterSend()` cleans up on success.
- **Residual risk:** `sys_get_temp_dir()` = `/tmp` (world-readable, `o+rw`); if an exception occurs between `fopen()` and `response()->download()`, the temp file persists with form answer data in it. No `try/finally` cleanup.
- **Fix:** Use `storage/app/private` (Laravel-managed, not world-readable) with `tempnam()`. Wrap in `try/finally` to guarantee `unlink()` on failure. Alternatively, pipe directly to response stream and skip temp file entirely.

---

## What Was Verified in Code (Evidence)

### .env
```
APP_DEBUG=false
LOG_LEVEL=warning
SESSION_SECURE_COOKIE=true
```
No `LOG_LEVEL=debug` line remaining.

### SecurityHeaders.php
Emits all required headers: CSP, HSTS (HTTPS-gated), X-Content-Type-Options, X-Frame-Options, X-XSS-Protection (1;mode=block), Referrer-Policy, expanded Permissions-Policy.

### SubmissionController::sanitizeAnswer()
- text/textarea/email → `htmlspecialchars(ENT_QUOTES, UTF-8)` + `Str::limit(5000)`
- number/star → numeric cast, non-numeric returns `null`
- date/time → strict `DateTime::createFromFormat()` round-trip validation
- radio/select/checkbox/priority_rearrange → `htmlspecialchars()` per value
- All Blade views use `{{ }}` (auto-escaped)

### Form.php
```php
protected $guarded = ['id', 'fmu_id'];
```
`fmu_id` is mass-assignment-protected.

### config/session.php
```php
'secure' => env('SESSION_SECURE_COOKIE', false),  // .env = true
'http_only' => true,
'same_site' => 'lax',
```

### AuthController::login()
```php
cookie('auth_token', $rawToken, …, '/', null,
    config('session.secure', false),  // true in prod
    true,  // HttpOnly
    true,  // raw (no encrypt)
    'lax'  // SameSite
)
```

### routes/web.php
- `throttle:public-form-view` (120/min/IP) → `GET /forms/{unique_link}` and `/fill`
- `throttle:public-form` (30/min/IP) → `POST /forms/{unique_link}/submit`
- `throttle:auth` (100/min/IP) → login routes
- `CheckAuth` middleware on all dashboard routes

### CheckAuth.php
No `Log::info` call. Token validation via `Hash::check()` against `token_hash`. No token data written to logs.

### AnalyticsController::export()
Uses `bin2hex(random_bytes(8))` for suffix, `response()->download(…)->deleteFileAfterSend()`.

### Fmu.php
`token_hash` and `token_expires_at` in `$guarded`. Password not in `$fillable`.

---

## Anti-Slop Self-Check

| Rule | Pass? |
|------|-------|
| Read actual code (not self-report) | Yes — all files read directly |
| Adversarial cases considered | Yes — XSS vectors, mass-assignment paths, temp-file leak |
| No secrets in code | Verified — `.env` has `APP_KEY` (expected in dev), `REDIS_PASSWORD`/`MAIL_PASSWORD` both `null` |
| No over-permission | N/A (Laravel web app, no Android permissions) |
| No untrusted input reaching sink | `sanitizeAnswer()` + Eloquent parameter binding verified |
| No default-allow logic | `CheckAuth` → redirect to login; `GetUserInfo()` → `abort(403)` on null |
| No vague approval | Evidence cited per finding |
| No silent failure | `deleteFileAfterSend()` covers success path; exception path flagged as F10 |
| No ignored third-party risk | Composer dependencies not audited (out of scope for this diff-based gate) |
| No missing logging concern | `LOG_LEVEL=warning` in `.env`; token logging removed from `CheckAuth` |

---

## Summary

- **Fixed:** F1, F2, F3, F4, F5, F6, F7, F8, F11, F12 (10 of 12)
- **Open:** F9 (email verification), F10 (CSV temp file cleanup on exception)
- **Severity of open findings:** Both MEDIUM — not production blockers for a local dev deploy, but should be resolved before any public-facing deployment.

**Gate decision: REFUSE** — two findings remain open (F9, F10). Logic agent to fix; security to re-audit.
