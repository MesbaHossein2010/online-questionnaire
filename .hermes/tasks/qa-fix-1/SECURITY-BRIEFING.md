# Delegation — qa-fix-1 (security gate)

## Specialist
Role: security
Doctrine skill: `security-mastery` (load first)

## Contract
1. **Objective:** Audit the logic hand-off (route fixes + 2 controller changes) and the UI/UX redesign diff. Refuse or approve. Write a security test file that catches the real defects. Do NOT fix code.
2. **Output:** `OUTPUT/security-report.md` (findings + STRIDE + approval state) and `tests/Feature/SecurityGateTest.php`. Both under `/home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/qa-fix-1/`.
3. **Tools allowed:** terminal, read_file, patch, write_file. Read-only on app code. You may ADD test files. You may NOT modify controllers, views, models, routes, or AuthController.
4. **Boundary:** Audit only. Report defects; logic fixes. No styling review.

## What to audit (diff-based, these are the uncommitted changes)
`git -C /home/mesbahossein/workspace/online-questionnaire status -sb`
The full working tree has: UI/UX redesign (views, tokens.css, uiux.js), logic route fixes
(forms/*, analytics/* views), and two controller changes by logic:
- `FormController::index()` — `->get()` → `->paginate(20)`
- `AnalyticsController::index()` — added `$completionRate`, `$chartByForm`, `$starDistribution`
- `AnalyticsController::show()` — `$answers->map(fn($v) => is_array($v) ? $v[0] : $v)->countBy()`
  and added `$questionStatsJson`
Read the full `git diff` of these files. Also `git diff resources/views` for the redesign.

## High-risk focus (this project)
- **Authorization / IDOR:** FMU-owned forms. `CheckAuth` middleware (session cookie) gates
  dashboard. Public fill/submit routes are open. Verify `FormController::show/update/destroy/toggle/export`
  and `AnalyticsController::show` enforce ownership: a form belonging to FMU A must NOT be
  readable/mutable by FMU B or a guest. Confirm `GetUserInfo()` returns the session FMU and the
  controller scopes to `$fmu->forms()`, not `Form::find($id)` with no owner check.
- **XSS in analytics:** `questionStatsJson` is passed to the view and likely embedded in
  `<script>` / `JSON.parse`. Verify it is escaped with `json_encode` + `JSON_HEX_TAG | JSON_HEX_AMP |
  JSON_HEX_APOS | JSON_HEX_QUOT`. Unencoded JSON of user-typed answers is a stored-XSS vector.
- **Secrets scan:** `grep -rn "SecurePass123\|123456\|password.*=" ` in resources/views, app, config.
  The seeder uses `123456` (known, dev-only — note it, don't block). Look for NEW hardcoded
  tokens, API keys, or `APP_KEY` leakage in the redesigned views/JS (`public/js/uiux.js`,
  `resources/js/uiux.js`, `resources/css/tokens.css`).
- **Input validation on submission:** `FormController::store/update`, `SubmissionController`
  (if exists) — check required-field + type validation, no mass-assignment of `fmu_id` / `id`
  from the client. Check `is_active` / `fmu_id` cannot be mass-assigned in a create.
- **CSRF:** login + form save + destroy + toggle must go through the CSRF middleware (verify
  the routes are not in the `$except` list).
- **Rate limiting / lockout on login** (AuthController) — note absence, don't block.

## Security test to write (tests/Feature/SecurityGateTest.php)
- IDOR: create two FMU A & B with one form each; log in as B; assert `GET /forms/{A-id}` and
  `POST /forms/{A-id}` → 403 or 404 (not 200). Same for analytics.
- XSS: store a submission whose text answer is `<img src=x onerror=alert(1)>` then fetch
  `/analytics/{id}` and assert the payload is NOT present as raw HTML in the response body.
- Mass-assignment: POST a form create with `fmu_id` spoofed to another FMU; assert it is
  ignored (form belongs to the session FMU).
Run `php artisan test tests/Feature/SecurityGateTest.php` — if any test fails because the
control is MISSING, report it as a defect (do not fix it). If the control is present, note
the test passed.

## Report
`OUTPUT/security-report.md`: scope, files audited, STRIDE findings, each defect
(file:line, risk, fix for logic), test results, approval state (APPROVE / REFUSE + reason).
