# Phase 3: Analytics Enhancement

## Objective
Add rich visual analytics to the analytics pages: bar charts, pie/donut charts, completion rate, time distribution. Use Chart.js via CDN (no new npm dependency — single `<script src>` in the layout). Views only + minimal controller data additions.

## What to build

### 1. Analytics index (`analytics/index.blade.php`)
- Keep existing stat cards (form count, total submissions, active, inactive).
- Add a **bar chart** below stat cards: submissions per form (one bar per form).
- Add a **donut chart**: active vs inactive form count.
- Charts render on page load. Dark/light theme aware (read `data-theme` from `<html>`).

### 2. Analytics show (`analytics/show.blade.php`)
- Keep existing per-question breakdown.
- Add **completion rate card**: `completedCount / total` as percentage.
- Add a **time histogram**: submissions per day (last 30 days). Bar chart.
- For radio/select questions: add a **pie chart** alongside the bar list.
- For star questions: add a **distribution bar chart** (1★–5★).
- All charts responsive. RTL-friendly labels.

### 3. Chart.js setup
- Add to `layouts/app.blade.php` in `@stack('scripts')`:
  ```html
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  ```
- Each view that needs charts pushes a `<script>` that instantiates Chart.js with data passed from Blade (via `@json($data)`).
- Chart colors: use CSS custom properties. Read `getComputedStyle(document.documentElement).getPropertyValue('--accent')` at render time.
- Dark theme: gridlines `rgba(255,255,255,0.06)`. Light: `rgba(0,0,0,0.06)`.

### 4. Controller changes (minimal)
`AnalyticsController::show()` — add these to the data passed to view:
```php
// Time distribution (last 30 days)
$timeDist = $submissions
    ->groupBy(fn($s) => $s->submitted_at->format('Y-m-d'))
    ->map(fn($group) => $group->count())
    ->sortKeys()
    ->values()
    ->all();

// Daily labels (last 30 days)
$dayLabels = collect(range(29, 0))->map(fn($d) => now()->subDays($d)->format('Y-m-d'))->values()->all();
```
Pass `timeDist` and `dayLabels` to the view.

In `AnalyticsController::index()`, add:
```php
$formSubmissions = $forms->map(fn($f) => $f->submissions_count)->values();
$formLabels = $forms->pluck('title')->values();
```
Pass `formSubmissions` and `formLabels` to the view.

## Constraints
- No new npm dependencies. Chart.js from CDN only.
- All existing tests must still pass.
- Persian labels for chart titles/axes.
- RTL: chart direction stays LTR (standard). Labels in Persian.
- Responsive: charts resize on window resize.
- `prefers-reduced-motion`: disable chart animations when set.
- Do NOT change public layout or public form views.
- Do NOT change `submissions/fill.blade.php`, `intro.blade.php`, `thankyou.blade.php`.

## Output
- Write changed files.
- Run `php artisan test` and `python3 tests/qa/smoke_test.py`.
- Write results to `OUTPUT/test-results.md`.
