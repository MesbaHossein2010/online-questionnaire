# Phase 5 — Exhaustive Browser QA

## Objective
Full interactive browser test of the online-questionnaire app at `http://localhost:8000`.
Every button, every field, every feature. Click, type, submit, navigate. Find bugs. Fix them. Retest. Cycle until flawless.

## Test Account
- Email: `me@me.com`
- Password: `SecurePass123!`
- Login: `http://localhost:8000/login`

## Scope (ALL of these)

### 1. Public pages (no auth)
- GET `/` — redirect to login or public form list?
- GET `/forms/{unique_link}` — form intro page (public layout, dark/light toggle works)
- GET `/forms/{unique_link}/fill` — fill page, slide-based questions, progress bar
- POST `/forms/{unique_link}/submit` — submit answers, redirect to thankyou
- GET `/forms/{unique_link}/thankyou` — thank-you page
- Dark/light toggle: click it, verify theme switches, verify persisted (reload)
- RTL check: all Persian text renders RTL, no LTR leaks

### 2. Auth flow
- GET `/login` — login form, public layout
- POST `/login` with wrong password → error message shown
- POST `/login` with wrong email → error
- POST `/login` correct → redirect to `/dashboard`
- GET `/dashboard` when logged out → redirect to `/login`

### 3. Dashboard + forms CRUD (authenticated)
- GET `/dashboard` — shows form list, stats
- Click "New Form" button → form creation form
- Create a form: fill title, unique_link, submit → redirect to form detail or dashboard
- Verify form appears in dashboard list
- Click edit on a form → question management
- Add questions: text, radio, select, star (all types)
- Edit question text, change type, reorder (if applicable)
- Delete question
- Delete form (verify confirmation)
- Enable/disable toggle on form
- CSV export button → downloads CSV

### 4. Analytics
- GET `/analytics` — bar chart (submissions per form), donut (form status)
- GET `/analytics/{form_id}` — completion rate card, 30-day histogram, pie chart, star distribution
- Charts render (Chart.js loaded from CDN), responsive, theme-aware
- Check both dark and light modes for chart visibility

### 5. Submissions
- GET `/submissions` — list of submissions
- Click a submission → detail view with all answers
- Verify XSS-safe rendering (stored answers are escaped)

### 6. Settings / profile
- Any settings page, password change, profile edit — test if exists

### 7. Edge cases
- Empty form (no questions) → fill page shows nothing or "no questions"
- Very long answer (5000+ chars) → validation error, not 500
- SQLi in form title → inert, form still created with escaped value
- XSS in answer → stored escaped, rendered escaped
- Access another user's form URL → 404
- Submit to disabled form → 404
- Submit to deleted form → 404
- Login rate limit (100/min) — skip (too slow to test)
- Public form rate limit — skip

### 8. UI/UX checks
- All buttons respond on click (no dead buttons)
- Form fields have labels, placeholders
- Error messages visible, not hidden
- Progress bar on fill page updates as you answer
- Slide navigation: next/prev buttons work
- Dark/light toggle persists across pages
- Responsive: narrow viewport (320px) — no horizontal scroll
- Console errors: open DevTools console, check for JS errors on every page

## Method
Use the browser tool. Navigate, click, type, observe. Screenshot key states.
For each bug found: document it, fix the code, retest that specific flow, then continue.
Fix in place. Do not stop at first bug. Cycle through ALL scope items.

## Rules
- Do NOT modify app logic unless fixing a real bug found by testing
- Do NOT add features
- Do NOT change the theme system
- Do NOT modify SecurityTest.php
- If a fix breaks other tests, run `php artisan test` to verify
- Log every bug found + fix to `.hermes/tasks/phase5-qa/OUTPUT/bugs.md`
- Final test result to `.hermes/tasks/phase5-qa/OUTPUT/test-results.md`

## Verdict
APPROVE if: all features work, no console errors, no 500s, RTL correct, dark/light works, all CRUD flows functional.
REFUSE if: any unfixable bug, any 500 error, broken flow.
