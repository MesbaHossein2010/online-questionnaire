# Context — final-security-gate

## Current state
Laravel 11 app, PHP 8.5, SQLite. Persian/RTL. Test account: me@me.com / 123456.
Last security fixes pushed as commit e9dcd1b. Subsequent commits: a926db8 (CSP, JS extraction).

## What was fixed in e9dcd1b
- SQL injection: raw DB::raw → parameterized Eloquent in AnalyticsController
- Mass assignment: $guarded added to Form model (fmu_id, id)
- Rate limiting: throttle middleware on public endpoints
- HSTS header added
- Session config: encrypt, http_only, same_site=lax
- Auth cookie: HttpOnly, SameSite=Lax
- LOG_LEVEL: debug → warning in .env (line 55 kept, line 9 duplicate removed)
- CSP: script-src 'self' 'unsafe-hashes'

## What may still be open
- APP_DEBUG=true in .env (flagged, not changed in code)
- Stored XSS: SubmissionController uses strip_tags() — is it sufficient?
- No Secure session cookie flag (HSTS covers it but cookie flag not set)
- CheckAuth middleware logs partial token
- Predictable CSV filename in /tmp
- Form mass-assignment fmu_id (should be guarded now — verify)
- No email verification
- X-XSS-Protection:0 (intentional, modern browsers)

## Key files
- `app/Http/Controllers/SubmissionController.php` — strip_tags, completed logic
- `app/Http/Controllers/AuthController.php` — cookie config
- `app/Http/Middleware/SecurityHeaders.php` — CSP, HSTS
- `app/Http/Middleware/CheckAuth.php` — token logging
- `config/session.php` — cookie flags
- `.env` — APP_DEBUG, LOG_LEVEL
- `app/Models/Form.php` — $guarded
- `routes/web.php` — throttle
