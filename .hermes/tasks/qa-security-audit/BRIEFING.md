# Delegation — qa-security-audit

## Specialist
Role: security
Doctrine skill: security-mastery

## Contract
1. **Objective:** Audit the FMU questionnaire app at http://localhost:8000 for security vulnerabilities. Run adversarial tests. Write findings.
2. **Output:** Write audit report to `/home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/qa-security-audit/OUTPUT/audit-report.md`
3. **Tools allowed:** terminal, read_file, execute_code, browser_exec
4. **Boundary:** Do NOT modify application code. Audit only. Report findings with file paths and line numbers.

## Project
Root: `/home/mesbahossein/workspace/online-questionnaire`
Server: `http://localhost:8000`
Login: `me@me.com` / `123456`
Stack: Laravel 11, PHP 8.5, SQLite, Blade, Vite, Tailwind

## Audit checklist (STRIDE)

### Spoofing
- [ ] Can an unauthenticated user access /dashboard?
- [ ] Can user A access user B's forms (IDOR)?
- [ ] Can a forged session cookie grant access?

### Tampering
- [ ] Can CSRF be bypassed (POST without token)?
- [ ] Can form data be tampered via URL params?
- [ ] Can a submitted answer be modified after submit?

### Repudiation
- [ ] Are submissions logged with IP, user-agent, timestamp?
- [ ] Can a user deny submitting a form?

### Information Disclosure
- [ ] Does /analytics/{id}/export leak other FMU data?
- [ ] Do error pages show stack traces in production?
- [ ] Are DB errors exposed to the user?
- [ ] Do API responses leak internal IDs or foreign key names?

### Denial of Service
- [ ] Can a huge form title (10KB+) crash the app?
- [ ] Can 100+ questions in one form cause timeout?
- [ ] Can a recursive or malformed JSON in options field break rendering?

### Elevation of Privilege
- [ ] Can a user access another FMU's analytics?
- [ ] Can a user modify the unique_link to claim another form?
- [ ] Can a user POST to /forms/create with another fmu_id?

## High-risk patterns to check
- [ ] XSS: form title with `<script>alert(1)</script>` — is it escaped?
- [ ] SQL injection: `' OR 1=1 --` in any text field
- [ ] Path traversal: `../../etc/passwd` in unique_link or form ID
- [ ] Open redirect: /forms/{unique_link} with crafted link
- [ ] Mass assignment: POST /forms/create with extra fields (fmu_id, is_active)
- [ ] Race condition: two simultaneous submissions to same form
- [ ] Secrets in code: `grep -ri "password\|api_key\|secret\|token" app/ database/`

## Procedure
1. Load security-mastery skill.
2. Read all controllers, policies, and middleware.
3. Run each adversarial test against the live server.
4. Record every finding with: file path, line number, risk level, suggested fix.
5. Write report to OUTPUT/audit-report.md.
6. End with verdict: APPROVE or REFUSE.

## Verification
Master will: read the report, run the failing tests independently.
