# Phase 5 Context

## App
- URL: http://localhost:8000
- Laravel 11, PHP 8.5, SQLite
- Persian/RTL, dark/light theme (CSS vars, toggle in header)
- Auth: cookie-based (auth_token), bcrypt hash in DB
- Test account: me@me.com / SecurePass123!

## Routes (key ones)
- GET /login, POST /login
- GET /dashboard, GET /forms, POST /forms
- GET /forms/{id}/edit, POST /forms/{id}/questions
- DELETE /forms/{id}, PATCH /forms/{id}/toggle
- GET /forms/{id}/export (CSV)
- GET /forms/{unique_link}, /forms/{unique_link}/fill, /forms/{unique_link}/submit (POST), /forms/{unique_link}/thankyou
- GET /analytics, GET /analytics/{form_id}
- GET /submissions, GET /submissions/{id}

## Models
- Fmu (user), Form (fmu_id, unique_link, is_active, title), Question (form_id, type, text, options, is_required, order), Submission (form_id, ip, user_agent, progress, completed, meta), Answer (submission_id, question_id, answer_value)
- Question types: text, radio, select, star

## Theme
- `public/js/theme.js` — toggle in localStorage, sets `data-theme` on `<html>`
- CSS vars on `:root` and `[data-theme="dark"]`
- Public layout: `layouts/public.blade.php` (no sidebar, centered)
- App layout: `layouts/app.blade.php` (sidebar, Chart.js CDN)

## Known issues (from Phase 4 smoke test)
- API add questions: form link 404 in running app
- UI tests timeout: Playwright Firefox not available
- These may be stale — retest in browser

## Files to check for bugs
- `resources/views/` — all blade templates
- `public/js/public-form.js` — slide navigation
- `public/js/theme.js` — dark/light
- `app/Http/Controllers/` — all controllers
- `routes/web.php` — route definitions
