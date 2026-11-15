# Delegation — final-security-gate

## Specialist
Role: security
Doctrine skill: security-mastery

## Contract
1. **Objective:** Audit the final state of the online-questionnaire Laravel app for any remaining security findings. The prior audit (task-1) found 12 issues. Most are fixed. Verify which are actually fixed and which remain open.
2. **Output:** Write audit report to `/home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/final-security-gate/OUTPUT/audit-report.md`
3. **Tools allowed:** terminal, read_file, search_files
4. **Boundary:** Do NOT modify application code. Audit only. Do not run migrations or seed.

## Project
Root: `/home/mesbahossein/workspace/online-questionnaire`

## Prior audit findings (from task-1)
Read: `/home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/qa-security-audit/OUTPUT/audit-report.md`

## Steps
1. Load doctrine: `security-mastery`
2. Read the prior audit report
3. For each of the 12 findings, check the current code to see if it is fixed or still open
4. Key files to check:
   - `.env` — APP_DEBUG, LOG_LEVEL
   - `app/Http/Middleware/SecurityHeaders.php` — CSP, HSTS
   - `app/Http/Controllers/SubmissionController.php` — strip_tags XSS, mass assignment
   - `app/Models/Form.php` — $guarded
   - `config/session.php` — cookie flags
   - `app/Http/Controllers/AuthController.php` — auth cookie
   - `routes/web.php` — rate limiting
5. Write findings to OUTPUT/audit-report.md with verdict: APPROVE or REFUSE
6. If REFUSE, list exactly which findings remain open

## Verification
Master will read the report and check each open finding against the code.
