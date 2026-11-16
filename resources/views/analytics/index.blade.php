@extends('layouts.app')

@section('title', 'آنالیز')

@section('content')
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon stat-icon-blue" aria-hidden="true">📊</div>
    <div>
      <div class="stat-value">{{ $totalSubmissions }}</div>
      <div class="stat-label">کل پاسخ‌ها</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon stat-icon-green" aria-hidden="true">✅</div>
    <div>
      <div class="stat-value">{{ $activeForms ?? 0 }}</div>
      <div class="stat-label">فرم‌های فعال</div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon stat-icon-orange" aria-hidden="true">⏱️</div>
    <div>
      <div class="stat-value">{{ $completionRate ?? 0 }}%</div>
      <div class="stat-label">نرخ تکمیل</div>
    </div>
  </div>
</div>

<div class="panel">
  <h1 class="panel-title">داشبورد آنالیز</h1>
  <div class="charts-grid">
    <div class="chart-card">
      <h3 class="chart-title">پاسخ‌ها بر اساس فرم</h3>
      <div class="chart-wrap"><canvas id="chart-by-form"></canvas></div>
    </div>
    <div class="chart-card">
      <h3 class="chart-title">توزیع ستاره</h3>
      <div class="chart-wrap"><canvas id="chart-stars"></canvas></div>
    </div>
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script src="{{ asset("js/theme.js") }}" defer></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var byForm = {{ $chartByForm->toJson() }};
    var stars = {{ $starDistribution->toJson() }};
    var colors = getComputedStyle(document.documentElement);
    var primary = colors.getPropertyValue('--color-action-primary').trim() || '#2f80ed';
    var success = colors.getPropertyValue('--color-success').trim() || '#36a93e';

    if (byForm.data && byForm.data.length) {
      new Chart(document.getElementById('chart-by-form'), {
        type: 'bar',
        data: { labels: byForm.labels, datasets: [{ label: 'پاسخ', data: byForm.data, backgroundColor: primary }] },
        options: { responsive: true, maintainAspectRatio: false }
      });
    }
    if (stars.data && stars.data.length) {
      new Chart(document.getElementById('chart-stars'), {
        type: 'doughnut',
        data: { labels: stars.labels, datasets: [{ data: stars.data, backgroundColor: [primary, success, '#f4a933', '#e05252', '#7c5cfc'] }] },
        options: { responsive: true, maintainAspectRatio: false }
      });
    }
  });
</script>
@endpush
@endsection