# Delegation — qa-full-browse

## Specialist
Role: logic
Doctrine skill: logic-mastery

## Contract
1. **Objective:** Interact with EVERY page, button, input, form type, and feature of the FMU questionnaire app at http://localhost:8000. Find and fix every bug.
2. **Output:** Write bug report + fix notes to `/home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/qa-full-browse/OUTPUT/`
3. **Tools allowed:** terminal, read_file, patch, write_file, execute_code, browser_exec
4. **Boundary:** Do NOT modify migrations, seeders, or models. Do NOT change the DB schema. Only fix views, controllers, routes, and middleware.

## Project
Root: `/home/mesbahossein/workspace/online-questionnaire`
Server: `http://localhost:8000` (Laravel 11, PHP 8.5, SQLite)
Login: `me@me.com` / `123456`
Stack: Laravel + Blade + Vite + Tailwind (RTL Persian)
DB: `database/database.sqlite` (already migrated + seeded)

## Full test checklist

### 1. Auth flow
- [ ] GET /login → 200, form renders (Persian/RTL)
- [ ] POST /login with me@me.com / 123456 → redirect to /dashboard
- [ ] GET /dashboard → 200, shows form list
- [ ] POST /logout → redirect to /login
- [ ] GET /dashboard while logged out → 302 to /login

### 2. Dashboard
- [ ] Form list displays with titles, unique links, active status
- [ ] Each form has Edit / View / Submissions / Analytics / Delete buttons
- [ ] Delete button works (confirm dialog, then destroy)
- [ ] "Create Form" button → /forms/create

### 3. Create form (full CRUD)
- [ ] GET /forms/create → 200, form has: title, description, max_time, unique_link fields
- [ ] POST /forms/create with valid data → 302, new form appears in dashboard
- [ ] POST with empty title → validation error shown
- [ ] POST with duplicate unique_link → validation error
- [ ] POST with max_time=0 or negative → validation error
- [ ] POST with max_time null → allowed
- [ ] unique_link auto-generated if empty?

### 4. Edit form
- [ ] GET /forms/{id} → 200, pre-filled with form data
- [ ] POST update title/description → 302, changes saved
- [ ] Edit unique_link → allowed, must stay unique
- [ ] Toggle is_active → form deactivates, public link returns 404/redirect

### 5. Delete form
- [ ] POST /forms/{id} (DELETE) → form removed from DB
- [ ] Form no longer appears in dashboard
- [ ] Public link now 404

### 6. Questions — ALL 11 types
For EACH type, test: create in form editor, verify renders on public fill page, submit answer.
- [ ] radio: options display, single select, submit stores value
- [ ] checkbox: multiple select, submit stores array
- [ ] text: free input, submit stores string
- [ ] textarea: multi-line, submit stores string
- [ ] number: numeric input, submit stores number
- [ ] star: 1-5 star rating, submit stores number
- [ ] select: dropdown, submit stores value
- [ ] date: date picker, submit stores date string
- [ ] time: time input, submit stores time string
- [ ] email: email input, submit stores string, validates format
- [ ] priority_rearrange: drag-drop reorder, submit stores array

### 7. Public fill page
- [ ] GET /forms/{unique_link}/fill → 200 for active form
- [ ] GET /forms/{unique_link}/fill → 404/redirect for inactive form
- [ ] GET /forms/{unique_link}/fill → 404 for non-existent link
- [ ] All 11 question types render correctly on fill page
- [ ] Required questions show required indicator
- [ ] max_time timer shows and works
- [ ] Submit button at bottom

### 8. Submit form
- [ ] Complete ALL questions → POST → 302, success message, completed='yes'
- [ ] Leave some questions empty → submit → completed='no', partial save
- [ ] Submit with NO answers → completed='no'
- [ ] Submit twice → duplicate allowed? (check)
- [ ] Submit after max_time expires → blocked

### 9. Submissions view
- [ ] GET /forms/{id}/submissions → 200, table with submissions
- [ ] Each submission shows: submitted_at, ip, completed status
- [ ] Click submission → detail view with all answers
- [ ] Delete submission → removed from DB

### 10. Analytics
- [ ] GET /analytics → 200, shows form list
- [ ] GET /analytics/{id} → 200, shows charts/tables for form
- [ ] GET /analytics/{id}/export → CSV download (200, content-type text/csv)
- [ ] CSV has correct columns and data

### 11. Security
- [ ] Access /forms/{id} while logged out → 302 to /login
- [ ] Access /dashboard while logged out → 302 to /login
- [ ] CSRF: POST without token → 419
- [ ] XSS: submit form title with `<script>alert(1)</script>` → escaped in output
- [ ] SQL injection: form title with `' OR 1=1 --` → no error
- [ ] IDOR: access another FMU's form → blocked by policy

### 12. RTL / Visual
- [ ] Login page: dir="rtl", text right-aligned
- [ ] Dashboard: RTL layout, tables right-aligned
- [ ] Form editor: RTL, buttons right side
- [ ] Fill page: RTL, question text right-aligned
- [ ] Analytics: RTL, charts right-aligned

## Procedure
1. Load logic-mastery skill.
2. Start with auth flow (login, dashboard, logout).
3. Create a form manually via POST. Add questions of all 11 types.
4. Visit public fill page. Submit complete form. Submit incomplete form.
5. Edit the form. Change title, toggle active.
6. View submissions. Delete one.
7. View analytics. Export CSV.
8. Delete the form. Verify gone.
9. Run security checks (XSS, SQLi, CSRF, IDOR).
10. Check RTL on every page.
11. Fix every bug found. Re-test each fix.
12. Write report to OUTPUT/.

## Verification
Master will: run `php artisan test`, re-test fixed routes, read the report.
