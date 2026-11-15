# Phase 2: UI/UX Rework

## Objective
Transform the app's presentation layer: dark/light toggle, warm heartwarming design, fully responsive, clean public form link (no sidebar), motion design with question slide transitions.

## Files to change
- `resources/views/layouts/app.blade.php` — dashboard layout (FMU-only views). Keep sidebar.
- `resources/views/layouts/public.blade.php` — NEW. Clean layout for public form views. No sidebar. No nav. Just the form content centered.
- `resources/views/submissions/fill.blade.php` — Change to `@extends('layouts.public')`. Question-by-question slide transition. Progress bar at top.
- `resources/views/submissions/intro.blade.php` — Change to `@extends('layouts.public')`. Clean intro with estimated time. No FMU chrome.
- `resources/views/submissions/thankyou.blade.php` — Change to `@extends('layouts.public')`.
- `resources/views/auth/login.blade.php` — Add dark/light toggle. Clean card design.
- `resources/views/forms/index.blade.php` — Toggle button for enable/disable. CSV export button.
- All dashboard views — inherit theme from app layout.

## Design specs

### Dark/Light toggle
- CSS custom properties on `:root` (dark = default) and `[data-theme="light"]` (light overrides).
- Toggle button in top-right of layout (dashboard) and on public views (small floating button).
- Persist in `localStorage('fm-theme')`. Apply on `DOMContentLoaded` before render to avoid flash.
- Dark: bg `#0f1117`, card `#1a1d23`, text `#e8eaed`, accent `#5e81ac` (warm steel blue), secondary `#bf616a` (soft coral).
- Light: bg `#f7f7f8`, card `#ffffff`, text `#1e1e1e`, accent `#3b5998`, secondary `#d63384`.
- All colors via CSS custom properties. No hardcoded hex in views.

### Public form link (clean)
- New layout `layouts/public.blade.php`: centered content, max-width 680px, no sidebar, no nav, no FMU branding.
- Top: form title + description + estimated time badge.
- Questions shown ONE AT A TIME (JS-driven slide transition).
- Progress bar at top of viewport (thin, fixed). Shows "Question X of Y".
- Next/Back buttons per question. Last question shows Submit.
- On submit: POST to existing `/forms/{link}/submit`.
- Thank-you page: clean, centered, "Thank you" with checkmark animation.
- Responsive: mobile-first. 375px → 768px → 1024px.
- RTL: all `right`/`left` flipped. Persian text direction.
- Capture metadata on page load: POST to `/forms/{link}/capture-meta` (route exists from Phase 1).

### Motion / Animation
- Question transition: slide-in from left (RTL: slide from right), 300ms, `transform` + `opacity` only.
- Progress bar: smooth width transition 200ms.
- Button hover: subtle `transform: scale(1.02)`, 150ms.
- Card entrance: `opacity` + `translateY(10px)` fade-in on initial load, 400ms.
- Respect `prefers-reduced-motion`: disable all transitions when set.
- Star rating: individual star fills on hover, spring animation 200ms.

### Forms index (dashboard)
- Toggle button per form: shows "فعال" (green) or "غیرفعال" (red). Clicking toggles via PATCH.
- CSV export button per form row: link to `/forms/{id}/export`.
- Status column: use badge style (pill-shaped, colored background).

### Quality checklist
- [ ] Dark/light toggle works on all pages (dashboard + public + login)
- [ ] Theme persists across page loads
- [ ] No flash of wrong theme on load
- [ ] Public form: no sidebar, no nav, centered, clean
- [ ] Questions slide one at a time
- [ ] Progress bar visible
- [ ] Mobile 375px: no horizontal scroll, readable
- [ ] RTL: correct for all Persian text
- [ ] `prefers-reduced-motion` respected
- [ ] All existing functionality intact (no broken forms)
- [ ] 44px+ touch targets on all buttons

## Output
- Write all changed files.
- Create `resources/views/layouts/public.blade.php` (new).
- Create `public/js/theme.js` (new) — theme toggle logic.
- Create `public/js/public-form.js` (new) — question slide + metadata capture + progress bar.
- Update `resources/views/submissions/fill.blade.php` to use public layout + question-by-question.
- Run `php artisan test` and `python3 tests/qa/smoke_test.py`.
- Write results to `OUTPUT/test-results.md`.

## Constraints
- Do NOT change any controller, model, migration, or route files.
- Do NOT change `routes/web.php`.
- All changes are view-layer + JS only.
- Persian text preserved exactly.
- Use Vazirmatn font (already loaded).
