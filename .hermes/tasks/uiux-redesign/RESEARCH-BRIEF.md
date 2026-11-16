# Research Brief — uiux-redesign

## Role
research — knowledge gathering specialist.

## Task
Gather cited, actionable knowledge for the online-questionnaire UI/UX rebuild.
This is a Laravel 11 Blade app, RTL Persian, no CSS framework, pure CSS + vanilla JS.
The rebuild must cover: design tokens, light+dark themes, 11 question-type components,
5 admin pages, 3 public pages, analytics dashboard, login page.

## Questions to answer

### 1. WCAG 2.2 AA for RTL web apps
- Contrast ratio minimums (4.5:1 normal text, 3:1 large text/UI components).
- Touch target minimums (44x44px for mobile).
- Keyboard navigation patterns (focus management in modal dialogs, skip links).
- ARIA landmarks and roles for RTL layouts (no RTL-specific ARIA changes needed,
  but verify).
- Focus indicator minimums (3px minimum, not color-only).

### 2. Persian typography and Vazirmatn
- Vazirmatn weight ranges and optical sizing.
- Minimum line-height for Persian script (recommendation: 1.7-1.8).
- Font-size baseline for Persian body text (14px minimum).
- Letter-spacing considerations for Persian.
- Font-display: swap vs block strategy.

### 3. Design token architecture in CSS
- Best practice CSS custom property naming convention (BEM-style or flat).
- Token layering: primitive → semantic → component.
- How to handle light/dark themes with [data-theme] attribute.
- Color system: how many steps (50-900) for a practical app.
- Elevation/shadow scaling per theme.

### 4. RTL layout CSS patterns
- Logical properties (margin-inline-start vs margin-left) for RTL/LTR.
- Which CSS properties auto-mirror vs need logical property replacement.
- Flexbox direction in RTL (row vs row-reverse).
- Text alignment: text-align: start vs left.
- Common RTL pitfalls (absolute positioning, scroll direction, icon direction).

### 5. Dark mode design
- Surface elevation strategy (lighter = more elevated in dark mode).
- Color desaturation in dark mode.
- Avoid pure black (#000) — use #121212 or similar.
- Contrast ratios in dark mode (slightly relaxed but still 4.5:1).
- How to handle Chart.js in dark mode (text color, grid color, tooltip bg).

### 6. Component patterns (no framework)
- Button states: default, hover, active, focus, disabled, loading.
- Input states: default, hover, focus, error, disabled.
- Table patterns: sticky header, hover row, responsive (stacked cards on mobile).
- Card patterns: elevation levels, padding scale.
- Navigation: sidebar patterns, off-canvas mobile menu, active state.
- Form validation: inline errors, aria-describedby, error summary.

## Output
Write to /home/mesbahossein/workspace/online-questionnaire/.hermes/tasks/uiux-redesign/RESEARCH.md
Format: markdown sections per question. Cite sources (URL + date).
Keep actionable: specific values (contrast ratio 4.5:1, touch target 44px, etc.),
not generalities. The uiux agent will read this to make design decisions.

## Constraints
- No more than 3 web_search + 3 web_extract calls.
- Cite at least 2 external sources (WCAG 2.2, MDN RTL, or equivalent).
- Write in Simplified Technical English. Short sentences. One idea per sentence.
