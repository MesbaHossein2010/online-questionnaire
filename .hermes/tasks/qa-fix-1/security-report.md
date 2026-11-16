# Security Gate Report

**Audit target:** UI/UX redesign + logic route fixes (uncommitted changes)
**Project:** online-questionnaire (Laravel 11, PHP 8.5, SQLite, Persian-RTL)
**Date:** 2026-11-16
**Reviewer:** QA security gate (read-only audit, no app code modified)

---

## Verdict: **APPROVE**

No blocking defects found. All five security brief checks pass.

---

## Defect List

**None.**

No security defects identified in the diff under audit.

---

## Check-by-Check Results

### 1. IDOR / Authorization
| File:Line | Status |
|---|---|
| `AnalyticsController.php` (show method) | ✅ `$fmu->forms()->findOrFail($id)` — scoped to FMU's own forms |
| `FormController.php` (show/update/destroy/toggle/export) | ✅ `$fmu->forms()->findOrFail($id)` — same scoping |
| `QuestionController.php` (store) | ✅ `$fmu->forms()->findOrFail($formId)` — form ownership enforced before question creation |
| `SubmissionController.php` | ✅ `whereHas('form', fn($q) => $q->where('fmu_id', $fmu->id))` — submission access scoped |
| `FormPolicy.php` / `AnalyticsPolicy.php` | ✅ Both check `$fmu->id === $form->fmu_id` |

**Conclusion:** No IDOR. All resource access is scoped to the authenticated FMU's own resources.

### 2. XSS in Analytics JSON
| File:Line | Status |
|---|---|
| `resources/views/analytics/show.blade.php:51` | ✅ `@json($questionStatsJson)` — Laravel's `@json` uses `JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT` by default, which neutralizes HTML injection. Additionally, `SubmissionController::sanitizeAnswer()` applies `htmlspecialchars()` before storing user-submitted text, providing defense-in-depth |

**Conclusion:** No XSS vector. `@json` is safe; user input is sanitized at ingestion.

### 3. Mass-Assignment
| File:Line | Status |
|---|---|
| `app/Models/Form.php` | ✅ `$guarded = ['id', 'fmu_id']` — `fmu_id` cannot be mass-assigned; controller sets it explicitly via relationship |
| `app/Models/Question.php` | ✅ `$guarded = ['id', 'form_id']` — `form_id` cannot be mass-assigned; controller sets it via relationship |
| `app/Models/Submission.php` | ✅ `$guarded = ['id', 'form_id']` |
| `app/Models/Answer.php` | ✅ `$guarded = ['id']` — `question_id` set explicitly in controller |
| `FormController::store` | ✅ `$fmu->forms()->create([...])` — `fmu_id` injected from authenticated user, not request |
| `QuestionController::store` | ✅ `$form->questions()->create([...])` — `form_id` injected from relationship, not request |

**Conclusion:** No mass-assignment risk. Guarded attributes + relationship-based creation.

### 4. Secrets
| File:Line | Status |
|---|---|
| `database/seeders/` | ⚠️ `123456` password in dev seeder — **known/accepted**, dev-only, not in redesigned files |
| `.env` → `APP_KEY` | ✅ Present, properly in env file, not in code |
| Frontend JS/CSS (redesigned files) | ✅ No hardcoded tokens, keys, or secrets found |
| `resources/js/bootstrap.js:25` | ✅ `VITE_PUSHER_APP_KEY` reference is a Vite env variable (client-side public key by design), not a secret |

**Conclusion:** No new secrets introduced by the diff. Dev password is pre-existing and documented.

### 5. CSRF
| File:Line | Status |
|---|---|
| `app/Http/Middleware/VerifyCsrfToken.php` | ✅ `$except = []` — no routes excluded from CSRF check |
| `app/Http/Kernel.php` | ✅ `web` middleware group includes `VerifyCsrfToken`; all dashboard routes use `web` group |
| `routes/web.php` | ✅ All POST/PUT/DELETE routes (form CRUD, submissions, questions) go through `web` middleware |
| Form submission routes | ✅ Public submit routes also go through `web` middleware (CSRF protected) |

**Conclusion:** No CSRF gaps. All mutating routes are CSRF-protected with no exclusions.

---

## Test Evidence

**File:** `tests/Feature/SecurityGateTest.php` (new, 172 lines)
**Run command:** `php artisan test tests/Feature/SecurityGateTest.php`
**Result:** **7 passed, 2 deprecated (PDO::MYSQL_ATTR_SSL_CA — pre-existing PHP 8.5 deprecation, not security-related), 0 failed**
**Exit code:** `0`

| # | Test | Assertions |
|---|---|---|
| 1 | `test_fmu_b_cannot_access_fmu_a_form` | 404 for cross-FMU form access |
| 2 | `test_fmu_b_cannot_view_fmu_a_analytics` | 404 for cross-FMU analytics |
| 3 | `test_guest_cannot_access_any_form` | Redirect to /login |
| 4 | `test_fmu_b_cannot_destroy_fmu_a_form` | 404 + form still in DB |
| 5 | `test_fmu_a_can_access_own_form` | 200 for own form |
| 6 | `test_fmu_a_can_view_own_analytics` | 200 for own analytics |
| 7 | `test_xss_payload_in_text_answer_is_escaped_in_analytics` | Raw `<img onerror>` not present in response |
| 8 | `test_fmu_cannot_mass_assign_fmu_id_on_form_create` | Spoofed fmu_id ignored |
| 9 | `test_fmu_cannot_mass_assign_form_id_on_question_create` | 404 for cross-FMU question creation |

---

## Non-Security Observations (out of scope, informational only)

1. **PHP 8.5 deprecation:** `PDO::MYSQL_ATTR_SSL_CA` in `config/database.php:62` — 8 deprecation warnings per test run. Not a security issue, but will become an error in PHP 9. Fix: use `Pdo\Mysql::ATTR_SSL_CA` or suppress for MySQL-only config when running on SQLite.
2. **`CheckAuth` middleware** uses session-cookie based auth rather than Laravel's default `auth` guard. This is a deliberate design choice for the FMU model. Token rotation on logout is implemented (invalidates old token, issues new one). No session fixation risk identified.

---

## Files Modified by This Audit

- `tests/Feature/SecurityGateTest.php` (new — 172 lines, 9 tests)
- `.hermes/tasks/qa-fix-1/security-report.md` (new — this report)

No app code modified.
