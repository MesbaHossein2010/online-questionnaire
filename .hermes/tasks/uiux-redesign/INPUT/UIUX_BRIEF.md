# UI/UX Subagent Brief — View Token Migration

## Objective
Convert 12 Blade views from inline `style=""` attributes using **old token names** to pure CSS classes from `resources/css/app.css` (new design system). Zero inline styles in views after completion.

## Scope
**Files to convert (12 views):**
1. `resources/views/auth/login.blade.php`
2. `resources/views/dashboard/submissions/index.blade.php`
3. `resources/views/dashboard/submissions/show.blade.php`
4. `resources/views/forms/index.blade.php`
5. `resources/views/forms/show.blade.php`
6. `resources/views/forms/create.blade.php`
7. `resources/views/forms/edit.blade.php`
8. `resources/views/analytics/index.blade.php`
9. `resources/views/analytics/show.blade.php`
10. `resources/views/submissions/fill.blade.php`
11. `resources/views/submissions/intro.blade.php`
12. `resources/views/submissions/thankyou.blade.php`

**Already converted (9 components, 2 layouts):**
- `resources/views/layouts/app.blade.php` ✓
- `resources/views/layouts/public.blade.php` ✓
- `resources/views/components/question-radio.blade.php` ✓
- `resources/views/components/question-checkbox.blade.php` ✓
- `resources/views/components/question-text.blade.php` ✓
- `resources/views/components/question-textarea.blade.php` ✓
- `resources/views/components/question-number.blade.php` ✓
- `resources/views/components/question-date.blade.php` ✓
- `resources/views/components/question-email.blade.php` ✓
- `resources/views/components/question-star.blade.php` ✓
- `resources/views/components/question-time.blade.php` ✓

**Dead code (do not convert):**
- `resources/views/components/question-priority.blade.php` — zero references in any view; Logic subagent will handle

## Token Mapping (Old → New)

| Old Token (in views) | New Token (in app.css/tokens.css) | app.css Utility Class |
|---------------------|----------------------------------|----------------------|
| `--accent` | `--color-action-primary` | `.btn-primary`, `.text-primary`, `.bg-primary` |
| `--text-muted` | `--color-text-muted` | `.text-muted`, `.text-secondary` |
| `--danger` | `--color-danger` / `--color-error` | `.btn-danger`, `.text-danger`, `.bg-danger` |
| `--input-border` | `--color-border` | `.form-input`, `.input` (border included) |
| `--input-bg` | `--color-surface` / `--color-bg` | `.form-input`, `.input` (bg included) |
| `--success` | `--color-success` | `.btn-success`, `.text-success`, `.badge-success` |

## CSS Class Inventory (from app.css)
Key utility classes available (verified via grep):
- Layout: `.panel`, `.panel-header`, `.panel-title`, `.card`, `.table-wrap`, `.data-table`, `.stat-grid`, `.stat-card`, `.chart-grid`, `.form-group`, `.actions-row`, `.empty-state`, `.progress-bar-container`, `.progress-bar`, `.form-header`, `.form-title`, `.form-desc`, `.form-meta`, `.meta-badge`, `.form-navigation`, `.question-slide`, `.question-card`, `.question-label`, `.question-number`, `.question-text`, `.required-indicator`, `.form-field`, `.option-group`, `.option-label`, `.field-error`, `.modal-overlay`, `.modal-card`, `.modal-close`, `.btn`, `.btn-primary`, `.btn-secondary`, `.btn-outline`, `.btn-danger`, `.btn-success`, `.btn-sm`, `.badge`, `.badge-success`, `.badge-danger`, `.status-dot`, `.status-dot-open`, `.status-dot-closed`, `.intro-stats`, `.thankyou-icon`, `.thankyou-title`, `.thankyou-text`, `.thankyou-actions`
- Text: `.text-muted`, `.text-primary`, `.text-danger`, `.text-success`, `.sr-only`
- Spacing: `.space-*` (via CSS vars `--space-*`)
- Chart: `.bar`, `.bar-fill`

## Constraints
- **DO NOT** modify: layouts, components (already done), routes, controllers, models, config, database
- **DO NOT** change: Blade `@yield`/`@stack` names, `route()` calls, `session()` calls, form action URLs
- **DO NOT** add: npm dependencies; plain CSS + vanilla JS only
- **DO NOT** break: 72 passing PHP tests — run `php artisan test` after changes
- **DO NOT** remove: Vazirmatn font loading (Persian RTL mandatory)
- RTL Persian layout must be preserved
- Chart.js analytics views (`analytics/index`, `analytics/show`) — preserve Chart.js CDN usage and canvas elements; only replace inline styles on containers
- `question-priority` component — ignore (dead code)

## Deliverable
Write converted views to `.hermes/tasks/uiux-redesign/OUTPUT/views/` mirroring the source structure. Each file must:
1. Have zero `style=""` attributes
2. Use only classes from `app.css` (or new semantic classes you add to `app.css` if gaps exist — but prefer existing)
3. Preserve all Blade logic, loops, conditionals, `@push('scripts')` blocks
4. Pass WCAG 2.2 AA (contrast, focus states, ARIA)
5. Support light/dark mode via `data-theme` on `<html>` (already handled by uiux.js)

## Verification
- Run `php artisan test` — all 72 tests must pass
- Grep converted views for `style=` — must return zero matches
- Visual check: light/dark toggle works, RTL layout intact, charts render

## Context Files (read-only reference)
- `.hermes/tasks/uiux-redesign/INPUT/tokens.css` — CSS custom properties
- `.hermes/tasks/uiux-redesign/INPUT/app.css` — full design system (1043 lines)
- `.hermes/tasks/uiux-redesign/INPUT/uiux.js` — theme toggle logic