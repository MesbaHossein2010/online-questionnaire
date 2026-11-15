# Delegation — Phase 1: Data Layer

## Specialist
Role: logic
Doctrine skill: logic-mastery

## Contract
1. **Objective:** Rebuild the data layer: remove registration/verify-email, add metadata JSON capture on form open, completion tracking, enable/disable toggle per form, and CSV export per form.
2. **Output:** Write all changed/new files to `/home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/phase1-data-layer/OUTPUT/` and run tests.
3. **Tools allowed:** terminal, read_file, patch, write_file, search_files
4. **Boundary:** Do NOT modify UI/CSS/views styling. Do NOT touch security middleware or headers. Presentation is Phase 2.

## Project
Root: `/home/mesbahossein/workspace/online-questionnaire`
Files to read: `app/Models/Fmu.php`, `app/Models/Form.php`, `app/Models/Submission.php`, `app/Models/Answer.php`, `app/Http/Controllers/AuthController.php`, `app/Http/Controllers/SubmissionController.php`, `app/Http/Controllers/AnalyticsController.php`, `app/Http/Controllers/FormController.php`, `routes/web.php`, `database/migrations/*`

## Steps

### 1. Remove registration and email verification
- Delete `resources/views/auth/register.blade.php`
- Delete `resources/views/auth/verify.blade.php`
- Delete `app/Http/Middleware/VerifiedEmail.php`
- Remove register/verify routes from `routes/web.php`
- Remove register/verifyEmail methods from `AuthController.php`
- Remove `MustVerifyEmail` interface from `Fmu.php` (keep `email_verified_at` column for now)
- Remove `VerifiedEmail` middleware from `app/Http/Kernel.php`
- FMU creation is admin-only. No public sign-up.

### 2. Metadata JSON on submissions
- Ensure `Submissions` model has `metadata` column (JSON, nullable)
- On public form open (GET `/forms/{unique_link}/fill`), capture and store:
  - `user_agent` (full string)
  - `browser` (parse from UA)
  - `os` (parse from UA)
  - `screen_width`, `screen_height`
  - `locale` (from Accept-Language)
  - `timezone` (from client)
  - `referrer`
  - `opened_at` (timestamp)
- Store as JSON in `metadata` column
- The public fill page JS collects browser/OS/screen/timezone on load, POSTs to a new endpoint `/forms/{id}/fill/metadata` to record it
- If submission not yet created, create one with `completed=no` first

### 3. Completion tracking
- On first question submit: if no submission exists, create one with `completed=no`
- On each subsequent question: add answer record
- On last question: update submission `completed=yes`
- Track `progress` (current question index) on submission for abandonment reporting
- `abandoned` = `completed=no` AND `progress < total_questions`

### 4. Enable/disable toggle per form
- `forms` table already has `is_active` boolean
- Public fill routes check `is_active`: if `false`, show "Form is disabled" page
- FMU dashboard: toggle switch in form list to flip `is_active`
- API: `PATCH /forms/{id}/toggle`

### 5. CSV export per form
- `GET /forms/{id}/export` → downloads CSV
- Columns: submission_id, question_id, question_text, answer_value, submitted_at, ip, user_agent
- One row per answer
- Use `storage/app/private` + `try/finally` cleanup (existing pattern)

### 6. Migrations
- Add `metadata` JSON column to submissions if missing
- Add `progress` integer column to submissions (default 0)
- Run `php artisan migrate`

### 7. Test
- Run `php artisan test`
- Run `python3 tests/qa/smoke_test.py`
- Verify: register page gone, verify-email gone, metadata endpoint works, toggle works, export works

## Verification
Master will: re-run tests, check git diff, probe metadata endpoint with curl, verify register/verify routes removed.
