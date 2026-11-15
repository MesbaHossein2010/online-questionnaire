# Phase 4: Security Gate

## Role
Security specialist. Audit the full codebase. Write and run security tests.
You do NOT fix code. You report findings. The master re-dispatches logic if needed.

## What to audit

### 1. Authentication
- Login endpoint: is it rate-limited? (check `AuthController@login` or `Authenticate` middleware)
- Password hashing: bcrypt/argon2? Check `Fmu` model / migration / seeder.
- Session cookie flags: HttpOnly, Secure, SameSite. Check `config/session.php`.
- Logout: does it invalidate the session and CSRF token?

### 2. Authorization / IDOR
- `FormController`: does it check ownership? (Fmu → User relationship)
- `SubmissionController`: can a non-owner view/submit another form?
- `AnalyticsController`: can a non-owner see another form's analytics?
- `DashboardController`: scoped to current user?
- Public form access: `publicShow`/`publicSubmit` — does it check `unique_link` exists AND is active?

### 3. Input validation
- Form create/update: is `questions` validated? Array type, max items, per-field types?
- Submission: is answer input bounded? (string max length, integer range for stars)
- CSV export: does the filename come from user input? Path traversal risk?
- Metadata JSON: is the captured JSON size-bounded?

### 4. XSS / Output encoding
- All Blade views: `{{ }}` (escaped) vs `{!! !!}` (unescaped)?
- `submissions/fill.blade.php`: question titles/options rendered with `{!! !!}`?
- `analytics/show.blade.php`: answer text (user input) rendered unescaped?
- Chart.js data passed via `@json()`: is answer text escaped?

### 5. SQL injection
- All Eloquent queries: parameterized? Any raw DB::raw() or ->whereRaw() with user input?
- `AnalyticsController`: any string-built SQL?
- `FormController::exportCsv()`: file name from DB, not user input? OK.

### 6. Secrets
- `grep -ri "password\s*=\|api_key\s*=\|secret\s*=\|token\s*="` across the repo.
- Check `.env` and `.env.example` — no real secrets committed.
- Check `seeder` — test credentials OK in seeder, not in production.

### 7. CSRF
- All POST/PUT/PATCH routes: `FormRequest` or `middleware('csrf')`?
- API routes: if unauthenticated, check CSRF not required (or use stateless).

### 8. File handling
- `exportCsv()`: does it write to a temp file and clean up?
- Any file upload endpoints? Check for MIME validation and size limits.

### 9. Adversarial cases
- Submit to a disabled form: should 404 or show "inactive" message.
- Submit with oversized answer (>10KB): rejected gracefully.
- CSV export on form with 0 submissions: returns empty CSV with headers.
- Analytics on form with 0 submissions: no division by zero.
- Public form link: if form deleted, shows clean 404.
- Star rating: submit 0 or 6 stars: validation rejects.

## Output
Write `OUTPUT/security-report.md` with:
- Per-item: PASS / FAIL / WARN + file:line reference
- Adversarial test results (write and run a PHP security test file: `tests/SecurityTest.php`)
- Final verdict: APPROVE or REFUSE
- If REFUSE: list each finding with the exact fix needed

## Constraints
- Do NOT modify application code.
- Do write and run `tests/SecurityTest.php`.
- `php artisan test` and `python3 tests/qa/smoke_test.py` must pass.
