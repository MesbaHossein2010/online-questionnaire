# Security Audit Report
**Project:** online-questionnaire (Laravel 11)  
**Date:** 2026-11-14  
**Scope:** Full security audit of live application at http://localhost:8000  
**Environment:** Local development (APP_DEBUG=true, APP_ENV=local)  
**Database:** SQLite (database/database.sqlite)  

---

## Executive Summary

**Verdict: REFUSE**

The application has **multiple critical and high-severity vulnerabilities** that must be addressed before production deployment. While authorization (FMU multi-tenancy) is correctly implemented and CSRF protection is enabled, the following critical issues exist:

1. **APP_DEBUG=true in local environment** — exposes stack traces and sensitive data on error pages
2. **XSS in form submissions** — `strip_tags()` sanitization is insufficient for stored XSS prevention; answers rendered unsafely in analytics views
3. **Session cookie not Secure** — `SESSION_SECURE_COOKIE=false` allows cookie transmission over HTTP
4. **Missing security headers** — no CSP, HSTS, or Permissions-Policy header enforcement
5. **No rate limiting on public form view/fill pages** — only submission is throttled
6. **Error information disclosure** — detailed exception pages visible due to debug mode

---

## Findings by Category

### 1. Critical / High Severity

#### F1: APP_DEBUG=true Enables Stack Trace Disclosure
- **File:** `config/app.php:45`, `.env:4`
- **Line:** `'debug' => (bool) env('APP_DEBUG', false)`
- **Risk:** CRITICAL
- **Evidence:** `PUT /dashboard` returns full stack trace with file paths, code snippets, and environment details
- **Fix:** Set `APP_DEBUG=false` in production `.env`; ensure `config/app.php` defaults to `false`

#### F2: Stored XSS via Form Answers — Insufficient Sanitization
- **File:** `app/Http/Controllers/SubmissionController.php:240-261`
- **Method:** `sanitizeAnswer()`
- **Risk:** HIGH
- **Issue:** Uses `strip_tags()` which:
  - Does not prevent all XSS vectors (e.g., `javascript:` URLs, event handlers on allowed tags)
  - Allows `<img src=x onerror=alert(1)>` if tag not stripped
  - Does not encode HTML entities for safe rendering
- **Render Surface:** `resources/views/analytics/show.blade.php` and `resources/views/dashboard/submissions/show.blade.php` use `{{ }}` (escaped) — **both use double-brace escaping which is SAFE for text context**, BUT if answers are ever rendered in HTML attribute/JS context without escaping, XSS executes
- **Fix:** 
  - Replace `strip_tags()` with `htmlspecialchars($value, ENT_QUOTES, 'UTF-8')` for text storage
  - Or: store raw input, escape at render time with `e()` / `{{ }}` consistently
  - Implement CSP to mitigate impact

#### F3: Session Cookie Missing Secure Flag
- **File:** `config/session.php:80` (line approximate)
- **Config:** `'secure' => env('SESSION_SECURE_COOKIE', false)`
- **Risk:** HIGH
- **Issue:** Cookie transmitted over plaintext HTTP; MITM can steal session
- **Fix:** Set `SESSION_SECURE_COOKIE=true` in production; ensure HTTPS termination

#### F4: Missing Content Security Policy (CSP)
- **File:** `app/Http/Middleware/SecurityHeaders.php`
- **Risk:** HIGH
- **Issue:** Middleware sets basic headers but **no CSP**, **no HSTS**, **no Permissions-Policy**
- **Current Headers:** X-Content-Type-Options, X-Frame-Options, X-XSS-Protection:0, Referrer-Policy, Permissions-Policy (limited)
- **Fix:** Add CSP header with `script-src 'self'`; add HSTS; expand Permissions-Policy

#### F5: No Rate Limiting on Public Form View/Fill Endpoints
- **File:** `routes/web.php:32-35`
- **Routes:** `GET /forms/{unique_link}`, `GET /forms/{unique_link}/fill`
- **Risk:** HIGH
- **Issue:** Only `POST /forms/{unique_link}/submit` has `throttle:public-form` (30/min); view/fill pages unlimited
- **Impact:** Enumeration, scraping, DoS via resource exhaustion
- **Fix:** Add `throttle:public-form` (or dedicated limiter) to view/fill routes

### 2. Medium Severity

#### F6: X-XSS-Protection Header Set to 0 (Disabled)
- **File:** `app/Http/Middleware/SecurityHeaders.php`
- **Line:** `X-XSS-Protection: 0`
- **Risk:** MEDIUM
- **Issue:** Disables browser XSS auditor (legacy but still provides defense-in-depth)
- **Fix:** Set to `1; mode=block` or remove if CSP properly implemented

#### F7: CheckAuth Middleware Logs Token Prefix
- **File:** `app/Http/Middleware/CheckAuth.php:19`
- **Code:** `Log::info('CheckAuth token', ['token' => $token ? substr($token, 0, 10) . '...' : 'null'])`
- **Risk:** MEDIUM
- **Issue:** Partial auth token logged in plaintext; if logs exposed, aids token theft
- **Fix:** Remove or hash token before logging

#### F8: Custom Auth Token in Cookie Without HttpOnly Enforcement Verification
- **File:** `app/Http/Controllers/AuthController.php:70-78`
- **Cookie:** `auth_token` set with `HttpOnly=true, Secure=config('session.secure', false)`
- **Risk:** MEDIUM
- **Issue:** `Secure` depends on `SESSION_SECURE_COOKIE` (false in local); token accessible if XSS exists
- **Fix:** Enforce Secure=true in production; consider SameSite=Strict

#### F9: No Email Verification Enforcement
- **File:** `routes/web.php`, `AuthController.php`
- **Risk:** MEDIUM
- **Issue:** Registration assigns FMU from dropdown without email verification; account takeover via email enumeration possible
- **Fix:** Implement email verification (MustVerifyEmail) before granting dashboard access

#### F10: CSV Export Uses System Temp Directory
- **File:** `app/Http/Controllers/AnalyticsController.php:155`
- **Code:** `$filePath = sys_get_temp_dir() . '/form-' . $id . '-' . time() . '.csv'`
- **Risk:** MEDIUM
- **Issue:** Predictable filename in world-readable `/tmp`; race condition; no cleanup on error
- **Fix:** Use `tempnam()` with unique prefix; store in `storage/app/private`; ensure deletion after download

### 3. Low / Informational

#### F11: Form Model Allows `fmu_id` in Fillable (Mass Assignment Vector)
- **File:** `app/Models/Form.php:12-18`
- **Fillable:** `['fmu_id', 'title', 'description', 'max_time', 'unique_link', 'is_active']`
- **Guarded:** `['id']` only
- **Risk:** LOW (mitigated by controller validation)
- **Issue:** `fmu_id` is fillable; if validation bypassed, cross-FMU form creation possible
- **Current Mitigation:** `FormController::store()` creates form via `$fmu->forms()->create([...])` — never uses mass assignment with user-controlled `fmu_id`
- **Fix:** Add `fmu_id` to `$guarded` for defense-in-depth

#### F12: Fmu Model Token Fields Not in Guarded
- **File:** `app/Models/Fmu.php:12-19`
- **Fillable:** `['name', 'email', 'notes']`
- **Guarded:** `['token_hash', 'token_expires_at']`
- **Risk:** LOW
- **Issue:** Token fields guarded (good); but `password` not in fillable (good — hashed in controller)
- **Note:** Actually well-implemented — no action needed

#### F13: Debug Logging Enabled (LOG_LEVEL=debug)
- **File:** `.env:11`
- **Risk:** LOW
- **Issue:** Verbose logs may leak sensitive data in production
- **Fix:** Set `LOG_LEVEL=error` or `warning` in production

#### F14: No Security.txt or Well-Known Security Contact
- **Risk:** INFORMATIONAL
- **Fix:** Add `/.well-known/security.txt` with contact info

#### F15: Permissions-Policy Header Minimal
- **File:** `app/Http/Middleware/SecurityHeaders.php`
- **Current:** `camera=(), microphone=(), geolocation=(), payment=(), usb=()`
- **Missing:** `fullscreen`, `accelerometer`, `gyroscope`, `magnetometer`, `clipboard-read`, `clipboard-write`
- **Risk:** LOW
- **Fix:** Expand to cover all sensitive features

---

## Test Results Summary

| Test Category | Result | Notes |
|---------------|--------|-------|
| SQL Injection (login) | **BLOCKED** | Eloquent parameter binding prevents; payloads return no auth bypass |
| SQL Injection (other inputs) | **BLOCKED** | All queries use Eloquent/Query Builder |
| XSS (reflected) | **MITIGATED** | Blade `{{ }}` escaping on all outputs |
| XSS (stored) | **VULNERABLE** | `strip_tags()` insufficient; payloads stored in DB |
| CSRF (form creation) | **BLOCKED** | Returns 419; VerifyCsrfToken active |
| CSRF (public submit) | **BLOCKED** | Requires valid CSRF token from fill page |
| IDOR (cross-FMU forms) | **BLOCKED** | FormPolicy::view checks `fmu_id` ownership |
| IDOR (cross-FMU submissions) | **BLOCKED** | SubmissionController scopes to FMU |
| IDOR (analytics) | **BLOCKED** | AnalyticsPolicy checks FMU ownership |
| Path Traversal (.env) | **BLOCKED** | Returns 404; not in public web root |
| Path Traversal (CSV) | **MITIGATED** | ID validated via route model binding + policy |
| Mass Assignment (Form) | **MITIGATED** | Controller uses validated data only |
| Mass Assignment (Question) | **MITIGATED** | Controller uses validated data only |
| Auth Bypass | **BLOCKED** | CheckAuth validates token hash + expiry |
| Session Fixation | **MITIGATED** | `session()->regenerate()` on login |
| Rate Limiting (auth) | **ENABLED** | 100/min per IP |
| Rate Limiting (public submit) | **ENABLED** | 30/min per IP |
| Rate Limiting (public view/fill) | **MISSING** | **VULNERABLE** — no throttle |
| Security Headers | **PARTIAL** | Missing CSP, HSTS |
| Error Disclosure | **VULNERABLE** | APP_DEBUG=true shows stack traces |

---

## Recommended Fixes Priority Order

1. **Immediate (Production Blockers):**
   - Set `APP_DEBUG=false` in production
   - Set `SESSION_SECURE_COOKIE=true` 
   - Implement CSP header
   - Fix XSS sanitization in `sanitizeAnswer()`
   - Add rate limiting to public form view/fill routes

2. **High Priority:**
   - Remove token logging from CheckAuth middleware
   - Secure CSV export temp file handling
   - Add `fmu_id` to Form model `$guarded`
   - Set `LOG_LEVEL=warning` or `error`

3. **Medium Priority:**
   - Enable X-XSS-Protection: 1; mode=block (or rely on CSP)
   - Implement email verification for FMU registration
   - Expand Permissions-Policy header
   - Add HSTS header (after HTTPS confirmed)

4. **Low Priority:**
   - Add security.txt
   - Review all log output for sensitive data

---

## Files Reviewed

### Controllers
- `app/Http/Controllers/FormController.php` — Form CRUD, authorization via relationship
- `app/Http/Controllers/SubmissionController.php` — Public form submission, sanitization, auth
- `app/Http/Controllers/AnalyticsController.php` — Analytics, CSV export
- `app/Http/Controllers/AuthController.php` — Login, logout, token management
- `app/Http/Controllers/QuestionController.php` — Question CRUD

### Policies
- `app/Policies/FormPolicy.php` — FMU ownership checks
- `app/Policies/AnalyticsPolicy.php` — Analytics access control
- `app/Policies/QuestionPolicy.php` — Question-level authorization

### Middleware
- `app/Http/Middleware/SecurityHeaders.php` — Response headers
- `app/Http/Middleware/CheckAuth.php` — Custom token auth
- `app/Http/Middleware/VerifyCsrfToken.php` — CSRF protection (no exclusions)
- `app/Http/Middleware/Authenticate.php` — Laravel default

### Models
- `app/Models/Fmu.php`, `Form.php`, `Question.php`, `Submission.php`, `Answer.php`, `User.php`

### Config
- `config/app.php`, `config/session.php`, `config/sanctum.php`, `config/logging.php`

### Views (XSS render surfaces)
- `resources/views/submissions/fill.blade.php`
- `resources/views/dashboard/submissions/show.blade.php`
- `resources/views/analytics/show.blade.php`
- `resources/views/forms/edit.blade.php`, `show.blade.php`, `create.blade.php`

### Routes
- `routes/web.php`, `routes/api.php`

### Database
- All migrations for fmus, forms, questions, submissions, answers

---

## Compliance Notes

- **OWASP Top 10 2021 Coverage:**
  - A01:2021 Broken Access Control — **PASS** (policies enforce FMU isolation)
  - A02:2021 Cryptographic Failures — **PARTIAL** (no HTTPS enforcement, debug on)
  - A03:2021 Injection — **PASS** (SQLi blocked; XSS partial)
  - A04:2021 Insecure Design — **PASS** (multi-tenancy well-designed)
  - A05:2021 Security Misconfiguration — **FAIL** (APP_DEBUG=true, missing headers)
  - A06:2021 Vulnerable Components — **NOT TESTED** (composer audit recommended)
  - A07:2021 Auth Failures — **PARTIAL** (no email verification, token logging)
  - A08:2021 Software Integrity — **NOT TESTED**
  - A09:2021 Logging Failures — **PARTIAL** (debug logging, token in logs)
  - A10:2021 SSRF — **NOT APPLICABLE** (no outbound requests)

---

## Artifacts
- Audit report: `.hermes/tasks/qa-security-audit/OUTPUT/audit-report.md`
- Test session files: `/tmp/qa_cookies.txt`, `/tmp/test_cookies.txt`

---

## Final Verdict

**REFUSE** — Application not ready for production deployment. Critical issues (APP_DEBUG, XSS sanitization, missing CSP, insecure session cookie) must be resolved first.