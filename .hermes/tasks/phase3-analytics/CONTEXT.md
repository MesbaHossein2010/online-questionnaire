# Phase 3 Context

## Available data in controller
`AnalyticsController::show()` already computes:
- `$stats` = total submissions, avg_rating, last_submitted
- `$questionStats` = array keyed by question ID with type-specific answer counts
- `$completedCount` = number of completed submissions
- `$submissions` = all submissions with answers loaded

`AnalyticsController::index()` already computes:
- `$forms` = withCount('submissions')
- `$totalSubmissions`, `$activeForms`, `$inactiveForms`

## What needs to be added to controller
- `AnalyticsController::show()`: `$timeDist` (submissions per day, last 30 days), `$dayLabels` (array of 30 date strings)
- `AnalyticsController::index()`: `$formSubmissions` (submissions_count per form), `$formLabels` (form titles)

## Chart.js
CDN: `https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js`
Add to `@push('scripts')` in `layouts/app.blade.php`.

## Theme
Read `data-theme` attribute from `<html>`. If "light", use light grid colors. If "dark" (default), use dark grid colors.

## Persian chart labels
- X axis: "روز" (day)
- Y axis: "تعداد" (count)
- Pie title: "تقسیم پاسخ‌ها"
- Bar title: "تعداد ارسال‌ها بر اساس فرم"
- Donut title: "وضعیت فرم‌ها"
