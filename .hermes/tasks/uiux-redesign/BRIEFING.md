# Delegation — uiux-redesign

## Specialist
Role: uiux
Doctrine skill: uiux-mastery (creative)
Supporting skills: ui-ux-craft-kit

## Contract
1. **Objective:** Perform a complete ground-up UI/UX redesign of the entire online-questionnaire app.
   Design system first, then rebuild every page and component. Modern light+dark, RTL Persian.
   Backend out of scope. Presentation only.
2. **Output:** Modified Blade views + CSS/JS files in the project. Summary to OUTPUT/REDIGN-SUMMARY.md.
3. **Tools:** terminal, read_file, write_file, patch, web_search, web_extract, vision_analyze.
4. **Boundary:**
   - DO NOT modify: routes/web.php, app/ (controllers, models, middleware, services), config/, database/.
   - DO NOT change: Blade @yield/stack names, route() calls, session() calls, form action URLs.
   - DO NOT add: new npm dependencies. Use plain CSS + vanilla JS. Chart.js CDN already in use — keep it.
   - DO NOT break: 72 passing PHP tests. Run `php artisan test` after changes.
   - DO NOT remove: Vazirmatn font loading (Persian script support is mandatory).

## Project
Root: /home/mesbahossein/workspace/online-questionnaire
Stack: Laravel 11, Blade, Vite, no Tailwind, plain CSS, RTL Persian (dir="rtl"), Chart.js 4.4 via CDN
Views: 25 Blade files + 2 layouts. All CSS is inline in layout <style> blocks.

### Files to read first
- resources/views/layouts/app.blade.php (415 lines, dashboard shell)
- resources/views/layouts/public.blade.php (657 lines, public form shell)
- resources/views/forms/index.blade.php (form list table)
- resources/views/forms/show.blade.php (form detail + questions)
- resources/views/forms/create.blade.php, edit.blade.php (form CRUD)
- resources/views/analytics/index.blade.php, show.blade.php (Chart.js dashboards)
- resources/views/auth/login.blade.php
- resources/views/submissions/fill.blade.php (question slide form)
- resources/views/submissions/intro.blade.php, thankyou.blade.php
- resources/views/dashboard/submissions/index.blade.php, show.blade.php
- resources/views/components/question-*.blade.php (11 question type components)
- resources/js/theme.js, resources/js/bootstrap.js
- public/js/confirm.js

### Files to modify
All 25 Blade views + 2 layouts + resources/css/app.css + resources/js/app.js
Create new: resources/css/tokens.css (design tokens), resources/js/uiux.js (shared UI interactions)

## Phases

### Phase 1 — Research
Load skills: uiux-mastery, ui-ux-craft-kit.
Research (web_search + web_extract):
- WCAG 2.2 AA: contrast ratios, touch targets, keyboard nav, focus indicators.
- RTL layout principles: spacing mirrors, scroll direction, text alignment.
- Persian typography: Vazirmatn weights, line-height (1.7-1.8 min for fa), font-size baseline 14px.
- Dark mode best practices: surface elevation, color temperature, desaturation.
- Component patterns: buttons, inputs, tables, modals, cards, navigation.

### Phase 2 — Design System
Create resources/css/tokens.css with CSS custom properties:
- Color: 5 primary, 5 secondary, 5 accent, 5 neutral, 4 semantic (success/warning/danger/info).
  Both light and dark themes via [data-theme="dark"] and :root (light default).
- Typography: Vazirmatn 300/400/500/600/700. Scale: 12/14/16/18/24/32/48px.
- Spacing: 4px base. Scale: 4/8/12/16/20/24/32/48/64px.
- Radius: 4/8/12/16/999px (sm/md/lg/full).
- Shadows: 3 levels (sm/md/lg) per theme.
- Transitions: 120ms fast, 200ms base, 300ms slow. cubic-bezier(0.4,0,0.2,1).
- Breakpoints: 375/480/768/1024/1200px.
- Z-index: 10/20/40/50/100/1000.

Create resources/js/uiux.js:
- Theme toggle (persist in localStorage, respect prefers-color-scheme).
- Modal open/close/focus-trap/ESC-close.
- Toast notification helper.
- Table row click handler.
- Confirm dialog helper (replace window.confirm).

### Phase 3 — Rebuild Layouts
Rewrite layouts/app.blade.php:
- Sidebar: 240px fixed right (RTL), logo + 3 nav items + user menu + logout.
- Collapsible sidebar at <768px (hamburger toggle, off-canvas).
- Top bar: page title + theme toggle + user avatar/menu.
- Content area: 16px padding, max-width 1400px.
- All CSS from tokens.css + app-specific classes. No inline <style> block.
- Accessibility: skip link, ARIA landmarks, keyboard nav.

Rewrite layouts/public.blade.php:
- Single column, max-width 720px, centered.
- Progress bar at top (4px, accent fill).
- Theme toggle (same mechanism as app layout).
- Card container: 16px radius, shadow-md, 24px padding.
- All CSS from tokens.css + public-specific classes. No inline <style> block.
- Preserve: skip link, footer note, progress bar ARIA.

### Phase 4 — Rebuild Components (question-*.blade.php)
All 11 question type components must use design tokens:
- Consistent 16px input height, 12px radius, 1px border, focus ring (3px accent shadow).
- Radio/checkbox: 20px custom control, accent-color in dark mode.
- Star rating: 44px touch target, 4px gap, hover fill.
- Priority/rearrange: 48px touch target, 6px drag handle.
- All RTL-safe: no left/right assumptions in CSS.

### Phase 5 — Rebuild Pages
For each of the remaining views (forms/index, forms/show, forms/create, forms/edit,
analytics/index, analytics/show, auth/login, submissions/fill, submissions/intro,
submissions/thankyou, dashboard/submissions/index, dashboard/submissions/show):

- Apply design system consistently.
- Tables: 12px cell padding, hover row highlight, sticky header on scroll.
- Forms: 16px field gap, 4px label-to-input gap, inline validation.
- Cards: 16px padding, 12px radius, shadow-sm, hover shadow-md.
- Buttons: 48px min-height, 12px radius, 600 weight, 1rem padding.
- Analytics: Chart.js canvases in 2-column grid (desktop), 1-column (mobile).
- Login: centered card, 320px max-width.
- Mobile: tables become stacked cards at <480px. Sidebar off-canvas at <768px.

### Phase 6 — QA
Run: php artisan test (all 72 must pass).
Run: npm run build (Vite must compile).
Visual check: open each route in browser, verify no broken layouts.
Verify: RTL correct (no mirrored spacing issues).
Verify: light + dark themes both look correct.
Verify: all 11 question types render correctly in both themes.

## Verification
Master will:
- Run php artisan test
- Run npm run build
- Open key routes in browser
- Check tokens.css is linked from both layouts
- Check uiux.js is loaded
- Verify no inline <style> blocks remain in layouts
- Verify all 25 views use design tokens (grep for var(--))
