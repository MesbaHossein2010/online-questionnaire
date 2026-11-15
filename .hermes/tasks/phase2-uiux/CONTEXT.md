# Phase 2 Context

## Project
Laravel 11 / PHP 8.5 / SQLite. Port 8000. Persian/RTL.
Test: me@me.com / 123456.

## Phase 1 already done (commit 75055d1)
- Register/verify-email removed. FMU = admin-only.
- Metadata JSON capture: `SubmissionController::captureMeta()` + route `/forms/{unique_link}/capture-meta`.
- Completion tracking: `progress` column on submissions, `completed` flag set on submit.
- Enable/disable toggle: `FormController::toggle()` + `PATCH /forms/{id}/toggle`.
- CSV export: `FormController::exportCsv()` + `GET /forms/{id}/export` (UTF-8 BOM).

## Available routes
See `routes/web.php` for full route list. Key public routes:
- `GET /forms/{unique_link}` — intro page
- `GET /forms/{unique_link}/fill` — fill form
- `POST /forms/{unique_link}/capture-meta` — metadata capture (Phase 1)
- `POST /forms/{unique_link}/submit` — submit form

Dashboard routes:
- `PATCH /forms/{id}/toggle` — enable/disable
- `GET /forms/{id}/export` — CSV export

## Current views structure
- `layouts/app.blade.php` — main dashboard layout with sidebar (dark theme hardcoded)
- `submissions/fill.blade.php` — currently extends app layout (has sidebar)
- `submissions/intro.blade.php` — currently extends app layout (has sidebar)
- `auth/login.blade.php` — standalone (no layout extends)

## UI/UX CraftKit recommendations
- Style: Conversion-Optimized (form-focused, minimalist, single CTA)
- Colors: warm teal `#0D9488` primary, orange `#EA580C` accent
- Animation: 150-300ms, transform/opacity only
- Touch: 44px+ targets
- Accessibility: 4.5:1 contrast, focus rings, aria-labels
