# Context — uiux-redesign

## Current state
- Two layouts hold ALL CSS inline in <style> blocks (app: 415 lines, public: 657 lines).
- 25 Blade views use classes defined in those <style> blocks.
- Two separate design systems exist: app layout (green accent #4caf50, #121212 bg)
  and public layout (blue accent #5e81ac, #0f1117 bg). They are inconsistent.
- resources/css/app.css is EMPTY (0 bytes). Vite bundles it but it has no content.
- resources/js/app.js only imports bootstrap.js (axios setup). No UI logic.
- No design tokens file exists. No shared CSS. No component library.

## The problem
Complete UI/UX reconstruction. Unified design system. All inline CSS extracted to tokens + shared CSS.
Two themes (light + dark). RTL Persian. WCAG 2.2 AA. No new npm dependencies.

## Existing design tokens (in app.blade.php :root)
--bg #121212 / light #f5f6fa
--sidebar-bg #1a1a1a / light #fff
--text #e0e0e0 / light #1a1d23
--text-muted #aaa / light #5f6368
--accent #4caf50 / light #2e7d32
--accent-hover #388e3c / light #1b5e20
--hover #333 / light #e8eaed
--danger #f44336 / light #c62828
--danger-hover #d32f2f / light #8e0000
--warning #f44336 / light #f57c00
--card-bg #1a1a1a / light #fff
--input-bg #2a2a2a / light #f8f9fa
--input-border #333 / light #ccc
--sidebar-width 220px

## Existing design tokens (in public.blade.php :root)
--bg #0f1117 / light #f7f7f8
--card-bg #1a1d23 / light #ffffff
--text #e8eaed / light #1e1e1e
--text-muted #9aa0a6 / light #5f6368
--accent #5e81ac / light #3b5998
--accent-hover #4c6d99 / light #2d4578
--accent-light rgba(94,129,172,0.15) / light rgba(59,89,152,0.12)
--secondary #bf616a / light #d63384
--danger #d63384 / light #d63384
--success #34a853 / light #1e8e3e
--warning #fbbc05 / light #f9ab00
--border #2d3239 / light #dadce0
--input-bg #14171c / light #ffffff
--input-border #3c4249 / light #dadce0
--overlay rgba(15,17,23,0.95) / light rgba(247,247,248,0.95)
--progress-bg #2d3239 / light #e8eaed
--progress-fill #5e81ac / light #3b5998
--shadow-sm/md/lg per theme
--radius-sm 6px / md 10px / lg 16px
--transition-fast 120ms / base 200ms / slow 300ms
--max-width 680px

## Existing JS
- resources/js/theme.js: theme toggle (reads/writes localStorage + data-theme on html).
- resources/js/bootstrap.js: axios setup (CSRF headers).
- public/js/confirm.js: window.confirm replacement for form submission confirmation.
- Inline scripts in submissions/fill.blade.php: question slide navigation, drag-reorder,
  progress bar update, form validation.

## Dependencies
- Chart.js 4.4.0 via CDN (analytics pages only).
- Vazirmatn font via Google Fonts CDN.
- No Tailwind, no Bootstrap, no CSS framework.

## Files to read
All 25 Blade views + 2 layouts + resources/js/*.js + public/js/*.js
