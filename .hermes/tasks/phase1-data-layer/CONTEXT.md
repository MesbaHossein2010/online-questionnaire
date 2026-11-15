# Context — Phase 1: Data Layer

## Current state
Laravel 11, PHP 8.5, SQLite. Persian/RTL.
Test account: me@me.com / 123456.
Server: localhost:8000.

## Models
- Fmu: name, email, password, token, email_verified_at, email_verification_hash
- Form: fmu_id, title, description, is_active, max_time, unique_link
- Question: form_id, type, text, is_required, order, options (JSON)
- Submission: form_id, ip, user_agent, completed (enum: yes/no), submitted_at
- Answer: submission_id, question_id, answer_value

## Routes (existing)
- GET /forms/{id}/fill — public form fill (rate-limited)
- POST /forms/{id}/submit — submit answers
- GET /forms/{id}/export — CSV export (AnalyticsController)
- POST /forms/{id}/toggle — toggle is_active (if exists)
- GET/POST /register, /verify-email/{token} — TO BE REMOVED

## Key files
- `app/Models/Fmu.php` — Has MustVerifyEmail (TO REMOVE), has $fillable with email_verified_at
- `app/Http/Controllers/AuthController.php` — Has register(), verifyEmail() (TO REMOVE)
- `app/Http/Middleware/VerifiedEmail.php` — GATES DASHBOARD (TO REMOVE)
- `app/Http/Controllers/SubmissionController.php` — Public fill + submit logic
- `app/Http/Controllers/AnalyticsController.php` — CSV export (existing, needs hardening)
- `app/Http/Controllers/FormController.php` — Form CRUD + toggle (may need adding)
- `routes/web.php` — All routes
- `database/migrations/` — Schema

## Enums
- question_type: radio, checkbox, text, textarea, number, star, select, date, time, email, priority_rearrange
- submission_status (completed): yes, no
