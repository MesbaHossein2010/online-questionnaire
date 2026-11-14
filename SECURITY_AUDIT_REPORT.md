# Security Audit Report — Online Questionnaire (Laravel 11)

**Date:** 2026-11-14
**Auditor:** Hermes Agent
**Scope:** Full codebase review — controllers, models, middleware, requests, views, routes, config

---

## Executive Summary

| Severity | Count |
|----------|-------|
| Critical | 4 |
| High     | 6 |
| Medium   | 8 |
| Low      | 5 |
| **Total** | **23** |

The application has a functional auth system but lacks defense-in-depth: no rate limiting, weak token handling, missing authorization policies, insufficient input validation, and several XSS/CSRF gaps. All critical issues are fixable with minimal code changes.

---

## Critical Findings

### C1 — No Rate Limiting on Auth Endpoints
**File:** `routes/web.php`, `AuthController.php`
**Impact:** Brute-force login, credential stuffing, token enumeration.
**Evidence:** `Route::post('/login', [AuthController::class, 'login'])` has no `throttle` middleware.
**Fix:** Apply `throttle:login` limiter (5 req/min) on login; `throttle:api` on token endpoints.

### C2 — Plaintext API Tokens in Database
**File:** `database/migrations/..._create_fmus_table.php`, `Fmu.php`, `AuthController.php`
**Impact:** Token theft = full account takeover. No rotation, no expiry.
**Evidence:** `$table->string('token', 255)->unique()->nullable();` stored as plaintext. `AuthController::login()` generates via `Str::random(60)` and sets cookie.
**Fix:** Hash tokens with `Hash::make()`, store hash only. Validate via `Hash::check()`. Add `token_expires_at` column. Rotate on login.

### C3 — Missing Authorization Policies (IDOR Risk)
**File:** `FormController.php`, `QuestionController.php`, `AnalyticsController.php`
**Impact:** Authenticated user can access/modify other FMUs' forms, questions, analytics by guessing IDs.
**Evidence:** Controllers check `fmu_id` inline but no Policy/Gate. `AnalyticsController` has **zero** ownership checks.
**Fix:** Create `FormPolicy`, `QuestionPolicy`, `AnalyticsPolicy`. Register in `AuthServiceProvider`. Use `$this->authorize()` in controllers.

### C4 — Public Form Submission Lacks Rate Limiting & CSRF
**File:** `routes/web.php` (public form routes), `SubmissionController.php`, `fill.blade.php`
**Impact:** Spam submissions, CSRF on public forms, resource exhaustion.
**Evidence:** Public routes `/forms/{unique_link}/fill` (POST) have no `throttle`. `fill.blade.php` uses `<form method="POST">` but **no `@csrf`**.
**Fix:** Add `throttle:public-form` (30 req/min/IP) on submission POST. Add `@csrf` to `fill.blade.php`. Validate `unique_link` format.

---

## High Findings

### H1 — Login Cookie Missing Secure Flags
**File:** `AuthController.php` (line ~68)
**Impact:** Token transmitted over HTTP, accessible to JS (no HttpOnly), no SameSite.
**Evidence:** `cookie('auth_token', $token, 60 * 24 * 30)` — no `secure`, `httponly`, `samesite`.
**Fix:** Use `cookie(..., secure: true, httponly: true, samesite: 'lax')`.

### H2 — TrustHosts Middleware Disabled
**File:** `app/Http/Kernel.php` line 18
**Impact:** Host header injection, cache poisoning, password reset poisoning.
**Evidence:** `// \App\Http\Middleware\TrustHosts::class,` commented out.
**Fix:** Uncomment and configure `ALLOWED_HOSTS` in `.env`.

### H3 — No Content Security Policy (CSP)
**File:** `config/session.php`, `bootstrap/app.php`, no CSP middleware
**Impact:** XSS via inline scripts/styles, mixed content.
**Fix:** Add CSP header via middleware or `spatie/laravel-csp`. Minimum: `default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; font-src 'self'; connect-src 'self'; frame-ancestors 'none';`.

### H4 — AnalyticsController Exposes All Data Without Ownership Check
**File:** `AnalyticsController.php` (all methods)
**Impact:** Any logged-in FMU sees all forms/submissions/analytics across all FMUs.
**Evidence:** `Form::with('questions')->findOrFail($id)` — no `where('fmu_id', auth()->id())`.
**Fix:** Scope all queries to `auth()->user()->fmu_id` (or use Policy).

### H5 — Mass Assignment: Unvalidated `fmu_id` in Requests
**File:** `FormController.php` `store()`, `update()`; `LoginRequest.php`
**Impact:** If validation passes, attacker could inject `fmu_id` via request payload.
**Evidence:** `Form::create($request->validated())` — `fmu_id` not in validation rules but in `$fillable`.
**Fix:** Explicitly exclude `fmu_id` from validated data or set it server-side only: `$form = $fmu->forms()->create([...])`.

### H6 — SQL Injection via Raw Queries (Not Found but Risk Exists)
**File:** None currently, but `AnalyticsController` uses complex DB::raw.
**Impact:** If user input reaches raw queries.
**Fix:** Use Eloquent query builder exclusively. If raw needed, use parameter binding.

---

## Medium Findings

### M1 — Token No Expiry / Rotation
**File:** `Fmu.php`, `AuthController.php`, migration
**Fix:** Add `token_expires_at` timestamp. Rotate on each login. Invalidate old tokens.

### M2 — Password Hash Algorithm Not Explicit
**File:** `Fmu.php`, seeder uses `Hash::make()`
**Risk:** Default may change. Explicitly use `bcrypt` or `argon2id`.
**Fix:** In `config/hashing.php` set `driver => 'argon2id'`.

### M3 — Session Config: Missing Secure Cookie Settings
**File:** `config/session.php`
**Findings:** `'secure' => env('SESSION_SECURE_COOKIE', false),` — defaults to false. `'same_site' => 'lax'` OK. `'httponly' => true` OK.
**Fix:** Set `SESSION_SECURE_COOKIE=true` in production `.env`.

### M4 — XSS in Blade: Unescaped Output in Analytics
**File:** `resources/views/analytics/show.blade.php` lines 43, 59, 101
**Evidence:** `{{ $answer }}` — escaped OK. But line 101: `{{ is_array($answer) ? implode('، ', $answer) : $answer }}` — if `$answer` is object/array with `__toString`, could bypass.
**Fix:** Use `e()` explicitly or ensure scalar. `@php $safe = is_array($answer) ? implode('، ', array_map('e', $answer)) : e($answer); @endphp {{ $safe }}`

### M5 — Public Form `unique_link` Predictable
**File:** `DatabaseSeeder.php` line 145: `'form-' . strtolower($fmuId) . '-' . ($index + 1) . '-' . Str::lower(Str::random(8))`
**Impact:** 8 random chars (36^8 ≈ 2.8T) — brute-forceable with rate limit bypass.
**Fix:** Use `Str::random(32)` or UUID. Add rate limit on public form access.

### M6 — IP/User-Agent/Referer Stored Without Sanitization
**File:** `SubmissionController.php` `store()` lines 89-91
**Risk:** Header injection, log injection, XSS if rendered unsafely.
**Fix:** Truncate, sanitize: `Str::limit($request->ip(), 45)`, `Str::limit($request->userAgent(), 500)`, `filter_var($referer, FILTER_SANITIZE_URL)`.

### M7 — No Audit Logging for Sensitive Actions
**File:** All controllers
**Impact:** No trail for login, form deletion, data export.
**Fix:** Log `auth.login`, `auth.logout`, `form.delete`, `analytics.export` with user ID, IP, timestamp.

### M8 — Exception Handler Doesn't Sanitize Error Output
**File:** `app/Exceptions/Handler.php`
**Risk:** Stack traces leak paths, config, DB structure in production.
**Fix:** Override `render()` to return generic error in production (`app.debug=false`).

---

## Low Findings

### L1 — `LoginRequest` Allows Weak Passwords
**File:** `app/Http/Requests/LoginRequest.php` line 18: `'password' => 'required|min:6'`
**Fix:** Min 12, require complexity, or use `Laravel\Fortify\Rules\Password`.

### L2 — No `password_confirmation` on Registration (N/A — no registration)
**Note:** FMU accounts created via seeder/admin only.

### L3 — Debugbar / Telescope Not Checked
**Risk:** If installed in production, leaks queries, requests.
**Fix:** Ensure `laravel-debugbar` and `laravel/telescope` are `require-dev` only.

### L4 — `.env` File Permissions
**Risk:** World-readable `.env` exposes APP_KEY, DB creds.
**Fix:** `chmod 600 .env`. Add to `.gitignore` (already).

### L5 — No Security Headers Middleware
**Fix:** Add `Referrer-Policy: strict-origin-when-cross-origin`, `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Permissions-Policy: geolocation=(), microphone=(), camera=()`.

---

## Files Requiring Changes

| File | Changes |
|------|---------|
| `routes/web.php` | Rate limiters, middleware groups, route organization |
| `app/Http/Controllers/AuthController.php` | Secure cookie, token hashing, rotation, rate limit |
| `app/Http/Controllers/FormController.php` | Policy authorization, server-side fmu_id |
| `app/Http/Controllers/QuestionController.php` | Policy authorization |
| `app/Http/Controllers/SubmissionController.php` | Rate limit, CSRF, input sanitization |
| `app/Http/Controllers/AnalyticsController.php` | Policy authorization, ownership scoping |
| `app/Http/Middleware/CheckAuth.php` | Token hash validation, expiry check |
| `app/Http/Requests/LoginRequest.php` | Stronger password rules |
| `app/Http/Requests/StoreFormRequest.php` (new) | Form validation |
| `app/Http/Requests/StoreQuestionRequest.php` (new) | Question validation |
| `app/Http/Requests/StoreSubmissionRequest.php` (new) | Public submission validation |
| `app/Models/Fmu.php` | Token hashing, expiry, accessor/mutator |
| `app/Models/Form.php` | Policy registration |
| `app/Models/Question.php` | Policy registration |
| `app/Policies/FormPolicy.php` (new) | Form authorization |
| `app/Policies/QuestionPolicy.php` (new) | Question authorization |
| `app/Policies/AnalyticsPolicy.php` (new) | Analytics authorization |
| `app/Providers/AuthServiceProvider.php` | Register policies |
| `app/Http/Kernel.php` | Enable TrustHosts, add security headers middleware |
| `config/session.php` | Secure defaults |
| `config/hashing.php` | Argon2id driver |
| `resources/views/auth/login.blade.php` | `@csrf` (has), ensure secure form |
| `resources/views/submissions/fill.blade.php` | Add `@csrf` |
| `resources/views/forms/*.blade.php` | Verify `@csrf` present |
| `resources/views/analytics/show.blade.php` | Explicit escaping |
| `bootstrap/app.php` | CSP middleware registration |
| `database/migrations/..._create_fmus_table.php` | Add `token_expires_at` |
| `.env.example` | Document security env vars |

---

## Recommended Implementation Order

1. **Immediate (Critical):** Rate limiting on auth, token hashing, AnalyticsController ownership, public form CSRF/rate limit
2. **High:** Policies for Form/Question/Analytics, TrustHosts, secure cookies, CSP
3. **Medium:** Token expiry/rotation, input sanitization, session config, exception handler
4. **Low:** Password policy, security headers, audit logging, `.env` perms

---

## Testing Checklist After Fixes

- [ ] Login brute-force blocked after 5 attempts
- [ ] Token in DB is hashed (not plaintext)
- [ ] User A cannot access User B's forms/questions/analytics
- [ ] Public form submission rate limited
- [ ] Public form has valid CSRF token
- [ ] Cookies have Secure, HttpOnly, SameSite=Lax
- [ ] CSP header present on all responses
- [ ] TrustHosts blocks unknown hosts
- [ ] Error pages don't leak stack traces in production
- [ ] Analytics export only shows own FMU data