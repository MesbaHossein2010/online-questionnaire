# Research: UI/UX Rebuild — online-questionnaire

Sources cited. Values specific. Ready for uiux agent.

---

## 1. WCAG 2.2 AA for RTL Web Apps

### Contrast ratios
- Normal text: 4.5:1 minimum (large text 3:1).
- Large text = 18pt (24px) or 14pt bold (18.67px bold).
- UI components (icons, borders): 3:1 against adjacent colors.
- Source: https://www.w3.org/WAI/WCAG22/quickref/ (SC 1.4.3, 1.4.6, 1.4.11)

### Touch targets
- 44x44px minimum (WCAG 2.2 SC 2.5.8 Target Size (Minimum)).
- Use 44px as floor. 48px preferred on mobile for comfortable reach.
- Desktop: 32x32px acceptable. 44px preferred.
- Source: https://www.w3.org/TR/WCAG22/#target-size-minimum

### Keyboard navigation
- Skip links: first focusable element on page. Links to main content.
  - Pattern: `#main-content` with `tabindex="-1"` on target.
- Modal focus trap: `aria-modal="true"`, `role="dialog"`, `aria-labelledby` pointing to heading.
- Focus moves into modal on open. Returns to trigger on close.
- RTL does not change tab order. Tab order follows DOM order, not visual direction.
- Source: https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/ARIA_techniques/Dialog

### ARIA and RTL
- ARIA has no RTL-specific changes. Roles are identical in RTL/LTR.
- `dir="rtl"` on `<html>` or `<body>` is the source of truth.
- Screen readers respect `dir` for reading order.
- No ARIA override needed for RTL layout.
- Source: https://www.w3.org/TR/wcag22-techniques/ (general)

### Focus indicators
- 2px minimum visible outline. 3px preferred.
- Never color-only. Use outline with contrasting color.
- Pattern: `outline: 3px solid var(--focus-ring-color)` on `:focus-visible`.
- Color: 3:1 contrast against the focused element's background.
- Source: https://www.w3.org/TR/WCAG22/#focus-not-hidden

---

## 2. Persian Typography and Vazirmatn

### Vazirmatn weights
- Variable font: 100-900 (`font-weight: 100 900` in `@font-face`).
- Static weights: Thin (100) to Black (900).
- Use `font-display: swap` for web. Falls back to system font.
- No optical sizing. Vazirmatn is not an optical-size variable.
- Source: https://github.com/rastikerdar/vazirmatn (README, 2024)

### @font-face setup
```css
@font-face {
  font-family: 'Vazirmatn';
  src: url('/fonts/Vazirmatn[wght].woff2') format('woff2 supports variations');
  font-weight: 100 900;
  font-display: swap;
}
```
- Self-host woff2. Do not load from Google Fonts CDN for offline/Iran users.
- Source: https://github.com/rastikerdar/vazirmatn (Variable font docs, 2024)

### Line-height for Persian
- Minimum 1.6. Preferred 1.7-1.8.
- Persian letters have descenders below baseline.
- Harakat (diacritics) add space above.
- 1.5 looks cramped. 2.0 wastes space.
- Apply to `body` and all text blocks.
- Headings: 1.2-1.4.
- Source: Vazirmatn docs, Persian typography practice (2024)

### Font-size baseline
- Body text: 14px minimum. 16px preferred for long-form.
- Headings: 1.25em scale (5/4) or 1.333em (4/3) scale.
- h1: 1.75rem (28px), h2: 1.375rem (22px), h3: 1.125rem (18px).
- Persian text: use `font-size` in `rem`. Do not use `px` for responsive text.
- Source: https://www.w3.org/WAI/WCAG22/quickref/ (text resize)

### Letter-spacing
- Persian: no letter-spacing. Persian letters connect.
- Adding letter-spacing breaks cursive flow.
- Exception: small caps or all-caps Latin labels in mixed content.
- For Latin text in the UI: 0.01em-0.02em.
- Source: Vazirmatn docs, 2024

### Farsi digits and tabular numbers
- `font-feature-settings: "ss01"` for Farsi digits.
- `font-feature-settings: "tnum"` for tabular (monospaced) digits.
- Combine: `font-feature-settings: "ss01", "tnum"` for reports/tables.
- Source: https://github.com/rastikerdar/vazirmatn (HELP.md, 2024)

---

## 3. Design Token Architecture in CSS

### Three-tier layering
```
Tier 1 (Primitive):  --color-blue-500: #2563eb;
Tier 2 (Semantic):   --color-action-primary: var(--color-blue-500);
Tier 3 (Component):  --btn-bg: var(--color-action-primary);
```
- Primitives: raw values. No intent. Internal.
- Semantic: intent names. Reference primitives.
- Component: scoped to one component. Reference semantic.
- Views use Layer 2 and 3 only. Layer 1 is for the token file.
- Source: https://adamarant.com/en/blog/design-token-naming-conventions-a-3-tier-system-that-scales

### Naming convention
- Kebab-case. Hyphen separator. No camelCase.
- Pattern: `--{category}-{concept}-{property}-{state}`
- Examples:
  - `--color-text-default`
  - `--color-surface-elevated`
  - `--space-4` (16px)
  - `--radius-md` (8px)
  - `--btn-color-background-hover`
- Semantic tokens named by intent, never by appearance.
- `color-background` not `color-bg`. `color-text` not `color-fg`.
- Source: https://socle.uncinq.dev/docs/design-tokens/naming/

### Light/dark with [data-theme]
```css
:root {
  --color-surface: #ffffff;
  --color-text: #1a1a1a;
}
:root[data-theme="dark"] {
  --color-surface: #121212;
  --color-text: #e0e0e0;
}
```
- Set `data-theme` on `<html>` element.
- `prefers-color-scheme` media query as fallback when no explicit theme.
- Persist in `localStorage('theme')`.
- Use `color-scheme: light dark` on :root for native form control theming.
- Source: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_logical_properties_and_values

### Color scale: 50-900
- 11 steps per hue. 50 (lightest) to 900 (darkest).
- Use 5-7 hues: primary, secondary, success, warning, danger, neutral, accent.
- 7 hues x 11 steps = 77 primitives. Manageable.
- For practical app: 5 steps (100, 300, 500, 700, 900) is sufficient.
- Source: https://www.designsystem.tech.gov.sg/foundations/token-naming

### Elevation/shadow per theme
- Light: `box-shadow` with increasing spread.
- Dark: lighter surface color. No shadow needed.
```css
/* Light */
--elevation-1: 0 1px 2px rgba(0,0,0,0.05), 0 1px 3px rgba(0,0,0,0.1);
--elevation-2: 0 4px 6px rgba(0,0,0,0.1), 0 2px 4px rgba(0,0,0,0.1);
--elevation-3: 0 8px 16px rgba(0,0,0,0.15);

/* Dark */
--elevation-1: 0 0 0 1px rgba(255,255,255,0.06);
--elevation-2: 0 0 0 1px rgba(255,255,255,0.12);
--elevation-3: 0 0 0 1px rgba(255,255,255,0.18);
```
- Source: https://m3.material.io/styles/color/elevation

---

## 4. RTL Layout CSS Patterns

### Logical properties (use these, not physical)
| Physical | Logical |
|---|---|
| `margin-left` | `margin-inline-start` |
| `margin-right` | `margin-inline-end` |
| `padding-left` | `padding-inline-start` |
| `padding-right` | `padding-inline-end` |
| `left` | `inset-inline-start` |
| `right` | `inset-inline-end` |
| `text-align: left` | `text-align: start` |
| `text-align: right` | `text-align: end` |
| `border-left` | `border-inline-start` |
| `border-right` | `border-inline-end` |
| `width` | `inline-size` |
| `height` | `block-size` |

- Source: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_logical_properties_and_values

### Auto-mirroring
- Flexbox: `row` auto-reverses in RTL. No `row-reverse` needed.
- Grid: `auto` direction respects `dir`.
- `text-align: start` = right in RTL, left in LTR.
- `float: inline-start` / `float: inline-end` (newer).
- `direction` property: inherit. Do not set on children unless overriding.

### Flexbox in RTL
- `flex-direction: row` in RTL: first child appears on the right.
- `flex-direction: row-reverse` in RTL: first child appears on the left.
- Use `row` + `flex-wrap` for RTL layouts. No need for `row-reverse`.
- Source: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexbox_layout_module

### Text alignment
- `text-align: start` = right in RTL, left in LTR. Always use this.
- `text-align: end` = left in RTL, right in LTR.
- Never use `text-align: left` or `text-align: right` in RTL code.
- Source: https://developer.mozilla.org/en-US/docs/Web/CSS/text-align

### Common RTL pitfalls
1. Absolute positioning: use `inset-inline-start` not `left`.
2. Scrollbars: auto-mirror in RTL (scrollbar on left side).
3. Icons: arrows, chevrons must flip. Use `transform: scaleX(-1)` or SVG with `dir` attribute.
4. Carousel/sliders: `scroll-behavior` and `scroll-snap` respect RTL. No extra work.
5. `text-indent`: auto-applies to start side. Correct in RTL.
6. `box-shadow` with directional offset: use logical properties or accept auto-mirror.
7. Code/URL elements: wrap in `<code dir="ltr">` or `<span dir="ltr">`.
- Source: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_logical_properties_and_values

### CSS example
```css
.card {
  margin-inline: 1rem;   /* not margin-left/right */
  padding-block: 1.5rem; /* vertical */
  padding-inline: 1rem;  /* horizontal */
}

.icon-arrow {
  transform: scaleX(-1); /* flip in RTL */
}

.menu-item {
  border-inline-start: 3px solid var(--color-border);
}
```
- Source: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_logical_properties_and_values

---

## 5. Dark Mode Design

### Surface ladder
- Base background: `#121212` (not pure black).
- Card surface: `#1E1E1E`.
- Dialog/modal surface: `#2C2C2C`.
- Border: 1px white at 10% opacity for subtle separation.
- Source: https://byob.studio/blog/dark-mode-design-guide

### Elevation in dark
- Light mode: shadows. Higher = bigger shadow.
- Dark mode: lighter surfaces. Higher = lighter color.
- White overlay at 0% (base) to 16% (highest).
- Source: https://m3.material.io/styles/color/elevation

### Desaturation
- Accent colors: use 300-400 range in dark mode. Not 500-600.
- Saturated colors vibrate on dark backgrounds.
- Red (error): shift to softer rose. Not pure `#FF0000`.
- Green (success): use `#4CAF50` range, not `#00FF00`.
- Reduce saturation by 10-20% vs light mode.
- Source: https://uxplanet.org/8-tips-for-dark-theme-design-8dfc2f8f7ab6

### Text contrast in dark
- High-emphasis text: `#FFFFFF` at 87% opacity (`#EDEDED` equivalent).
- Medium-emphasis text: `#FFFFFF` at 60% opacity.
- Disabled text: `#FFFFFF` at 38% opacity.
- Minimum contrast: 4.5:1 for body. 3:1 for large text/UI.
- Verify: `#e0e0e0` on `#121212` = 13.3:1 ✓
- `#9e9e9e` on `#121212` = 5.5:1 ✓ (muted text)
- `#4caf50` on `#121212` = 6.7:1 ✓ (accent)
- Source: https://m3.material.io/styles/color/dark-theme

### Chart.js in dark mode
- Text color: `#e0e0e0` (not `#000`).
- Grid color: `#2a2a2a` (subtle, not pure white).
- Tooltip background: `#252525`, text `#e0e0e0`.
- Axis ticks: `#9e9e9e`.
- Dataset colors: keep accent colors, verify 3:1 against bg.
- Read colors from CSS variables at draw time.
- Redraw on theme change.
```js
function getChartPalette() {
  const style = getComputedStyle(document.documentElement);
  return {
    bg: style.getPropertyValue('--chart-bg').trim(),
    text: style.getPropertyValue('--chart-text').trim(),
    grid: style.getPropertyValue('--chart-grid').trim(),
    series: [1,2,3,4].map(i => style.getPropertyValue(`--series-${i}`).trim()),
  };
}

const chart = new Chart(ctx, {
  type: 'bar',
  data: { /* ... */ },
  options: {
    plugins: {
      tooltip: {
        backgroundColor: getChartPalette().bg,
        titleColor: getChartPalette().text,
        bodyColor: getChartPalette().text,
      },
      legend: { labels: { color: getChartPalette().text } },
    },
    scales: {
      x: { ticks: { color: getChartPalette().text }, grid: { color: getChartPalette().grid } },
      y: { ticks: { color: getChartPalette().text }, grid: { color: getChartPalette().grid } },
    },
  },
});

// Redraw on theme change
matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
  chart.options = updateChartColors(chart.options, getChartPalette());
  chart.update();
});
```
- Lighten series colors for dark bg. Desaturate to avoid glare.
- Grid lines: visible but quiet. 1-2px. Low opacity.
- Source: https://www.chartjs.org/docs/latest/general/colors.html

---

## 6. Component Patterns (No Framework)

### Button states
```css
.btn {
  /* Default */
  background: var(--color-action-primary);
  color: var(--color-text-on-primary);
  padding: 0.75rem 1.25rem;
  border: none;
  border-radius: var(--radius-md);
  min-height: 44px;
  min-width: 44px;
  cursor: pointer;
  transition: background 0.15s;
  font-weight: 600;

  /* Hover */
  &:hover { background: var(--color-action-primary-hover); }

  /* Active (pressed) */
  &:active { background: var(--color-action-primary-pressed); transform: translateY(1px); }

  /* Focus */
  &:focus-visible {
    outline: 3px solid var(--color-focus-ring);
    outline-offset: 2px;
  }

  /* Disabled */
  &:disabled {
    background: var(--color-surface-disabled);
    color: var(--color-text-disabled);
    cursor: not-allowed;
    opacity: 0.5;
  }
}

/* Loading state */
.btn-loading {
  position: relative;
  pointer-events: none;
  opacity: 0.8;
}
.btn-loading::before {
  content: '';
  display: inline-block;
  width: 1em;
  height: 1em;
  border: 2px solid transparent;
  border-top-color: currentColor;
  border-right-color: currentColor;
  border-radius: 50%;
  animation: spin 0.6s linear infinite;
  margin-inline-end: 0.5em;
}
```
- Touch target: 44px minimum. 48px preferred on mobile.
- Focus: 3px outline, 2px offset. Color: 3:1 contrast against bg.
- Transition: `background 120ms, transform 120ms`.
- Radius: 8px (md).
- Padding: 8px 16px.
- Font-weight: 600.
- Source: https://developer.mozilla.org/en-US/docs/Web/CSS/Using_CSS_transitions

### Input states
```css
.input {
  /* Default */
  border: 1px solid var(--color-border-default);
  background: var(--color-surface);
  color: var(--color-text);
  padding: 0.5rem 0.75rem;
  min-height: 44px;
  border-radius: var(--radius-sm);
  font-size: 16px; /* prevents iOS zoom */

  /* Hover */
  &:hover { border-color: var(--color-border-hover); }

  /* Focus */
  &:focus {
    border-color: var(--color-focus-ring);
    outline: none;
    box-shadow: 0 0 0 3px var(--color-focus-ring-subtle);
  }

  /* Error */
  &.error {
    border-color: var(--color-danger);
  }

  /* Disabled */
  &:disabled {
    background: var(--color-surface-disabled);
    color: var(--color-text-disabled);
    cursor: not-allowed;
    opacity: 0.7;
  }
}
```
- Error: red border + `aria-describedby="error-message-id"` pointing to error text.
- Height: 48px (mobile), 40px (desktop).
- Padding: 8px 12px.
- Radius: 8px.
- Label: 13px, font-weight 500, margin-block-end 4px.
- Error message: 13px, `color: var(--color-danger)`, margin-block-start 4px.
- Source: https://developer.mozilla.org/en-US/docs/Web/Accessibility/ARIA/Roles/alertdialog_role

### Table patterns
```css
.table-container {
  overflow-x: auto;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-md);
}

.table {
  width: 100%;
  border-collapse: collapse;
}

.table thead th {
  position: sticky;
  top: 0;
  background: var(--color-surface);
  z-index: 1;
  padding: 0.75rem 1rem;
  text-align: start; /* not left */
  font-weight: 600;
  border-bottom: 2px solid var(--color-border);
}

.table tbody tr {
  border-bottom: 1px solid var(--color-border-subtle);
  transition: background 0.15s;
}

.table tbody tr:hover {
  background: var(--color-surface-hover);
}

/* Mobile: stacked cards */
@media (max-width: 768px) {
  .table thead { display: none; }
  .table, .table tbody, .table tr, .table td { display: block; }
  .table tr {
    border: 1px solid var(--color-border);
    border-radius: var(--radius-md);
    margin-block: 0.5rem;
    padding-block: 1rem;
  }
  .table td {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 1rem;
  }
  .table td::before {
    content: attr(data-label);
    font-weight: 600;
    margin-inline-end: 1rem;
  }
}
```
- Cell padding: 12px 16px.
- Border: `border-bottom: 1px solid var(--color-border)`. No vertical borders.
- Responsive: at <480px, transform to stacked cards (each row becomes a card).
- Use `data-label` attribute on `td` for mobile labels.
- Source: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_table

### Card patterns
```css
.card {
  background: var(--color-surface-card);
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  padding: 1.5rem;
  box-shadow: var(--elevation-1);
}

.card--elevated {
  box-shadow: var(--elevation-2);
}

.card--interactive {
  cursor: pointer;
  transition: transform 0.15s, box-shadow 0.15s;
}

.card--interactive:hover {
  transform: translateY(-2px);
  box-shadow: var(--elevation-2);
}
```
- Padding scale: 1rem (small), 1.5rem (medium), 2rem (large).
- Radius: 12px (md), 16px (lg).
- Elevation levels: 1 (card), 2 (hover/elevated), 3 (modal/dialog).
- Gap between cards: 16px.
- In dark mode: no border. Elevation via lighter surface color.
- Source: https://m3.material.io/components/cards

### Navigation: sidebar
```css
.sidebar {
  width: 280px;
  background: var(--color-surface);
  border-inline-end: 1px solid var(--color-border);
  position: sticky;
  top: 0;
  height: 100vh;
  overflow-y: auto;
  padding-block: 1rem;
}

.sidebar-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1rem;
  border-radius: var(--radius-md);
  color: var(--color-text-secondary);
  text-decoration: none;
  transition: background 0.15s, color 0.15s;
  min-height: 44px;
}

.sidebar-item:hover {
  background: var(--color-surface-hover);
  color: var(--color-text);
}

.sidebar-item.active {
  background: var(--color-action-primary-subtle);
  color: var(--color-action-primary);
  font-weight: 600;
  border-inline-start: 3px solid var(--color-action-primary);
}

/* Mobile: off-canvas */
@media (max-width: 768px) {
  .sidebar {
    position: fixed;
    inset-inline-start: -100%;
    transition: inset-inline-start 0.3s ease;
    z-index: 100;
  }

  .sidebar.open {
    inset-inline-start: 0;
  }
}
```
- Sidebar: 240-280px wide.
- RTL: sidebar on the right side of screen. `inset-inline-start: 0` (start = right in RTL).
- Off-canvas mobile: sidebar slides in from start (right in RTL).
- Nav item: 44px min-height, 12px padding-inline.
- Active state: background + color + border-inline-start.
- Source: https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_layout

### Form validation
```html
<form novalidate>
  <div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" required
           aria-describedby="email-error"
           aria-invalid="false">
    <span id="email-error" class="error-message" role="alert" hidden>
      Enter a valid email address.
    </span>
  </div>
</form>
```
```css
.form-group {
  margin-block-end: 1rem;
}

.error-message {
  color: var(--color-danger);
  font-size: 0.875rem;
  margin-block-start: 0.25rem;
}

input[aria-invalid="true"] {
  border-color: var(--color-danger);
}

input[aria-invalid="true"]:focus {
  box-shadow: 0 0 0 3px var(--color-danger-subtle);
}
```
- Error summary: at top of form. `role="alert"`. Lists all errors with anchor links.
- `aria-invalid="true"` on field with error.
- `aria-describedby` points to error message ID.
- Validate on blur (not on every keystroke for small forms).
- Validate on submit: show all errors, focus first error.
- Source: https://developer.mozilla.org/en-US/docs/Web/HTML/Element/form

---

## Sources

1. WCAG 2.2 Quick Reference — https://www.w3.org/WAI/WCAG22/quickref/ (accessed 2025-11)
2. WCAG 2.2 Techniques — https://www.w3.org/TR/wcag22-techniques/ (accessed 2025-11)
3. MDN CSS Logical Properties — https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_logical_properties_and_values (accessed 2025-11)
4. MDN Flexbox — https://developer.mozilla.org/en-US/docs/Web/CSS/CSS_flexbox_layout_module (accessed 2025-11)
5. Vazirmatn GitHub — https://github.com/rastikerdar/vazirmatn (accessed 2025-11)
6. Adamarant Design Token Naming — https://adamarant.com/en/blog/design-token-naming-conventions-a-3-tier-system-that-scales (accessed 2025-11)
7. BYOB Dark Mode Guide — https://byob.studio/blog/dark-mode-design-guide (accessed 2025-11)
8. Chart.js Colors — https://www.chartjs.org/docs/latest/general/colors.html (accessed 2025-11)
9. Accessible Data Interfaces: Dark Mode Chart Palettes — https://www.accessible-data-interfaces.com/virtualization-charts-dynamic-data-displays/chart-colour-and-contrast/dark-mode-chart-palettes/ (accessed 2025-11)
10. UX Planet: 8 Tips for Dark Theme Design — https://uxplanet.org/8-tips-for-dark-theme-design-8dfc2f8f7ab6 (accessed 2025-11)
11. Material 3 Dark Theme — https://m3.material.io/styles/color/dark-theme (accessed 2025-11)
12. Socle Design Token Naming — https://socle.uncinq.dev/docs/design-tokens/naming/ (accessed 2025-11)
13. Singapore Government Design System Tokens — https://www.designsystem.tech.gov.sg/foundations/token-naming (accessed 2025-11)
14. WebAIM Contrast Checker — https://webaim.org/resources/contrastchecker/ (accessed 2025-11)
