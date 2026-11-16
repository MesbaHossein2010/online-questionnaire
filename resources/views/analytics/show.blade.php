@extends('layouts.app')

@section('title', 'آنالیز فرم: {{ $form->title }}')

@section('content')
<div class="panel">
  <div class="panel-header">
    <h1 class="panel-title">آنالیز: {{ $form->title }}</h1>
    <a href="{{ route('dashboard.analytics') }}" class="btn btn-outline">بازگشت</a>
  </div>

  <div class="meta-grid">
    <div class="meta-item">
      <span class="meta-label">کل پاسخ‌ها</span>
      <span class="meta-value">{{ $stats['total'] ?? 0 }}</span>
    </div>
    <div class="meta-item">
      <span class="meta-label">تکمیل شده</span>
      <span class="meta-value">{{ $completedCount }}</span>
    </div>
    <div class="meta-item">
      <span class="meta-label">میانگین امتیاز</span>
      <span class="meta-value">{{ $stats['avg_rating'] ?? '—' }}</span>
    </div>
    <div class="meta-item">
      <span class="meta-label">آخرین پاسخ</span>
      <span class="meta-value">{{ $stats['last_submitted'] ?? '—' }}</span>
    </div>
  </div>
</div>

<div class="panel">
  <h2 class="panel-title">توزیع پاسخ‌ها برای هر سؤال</h2>
  <div class="charts-grid">
    @foreach($questionStats as $q)
      <div class="chart-card">
        <h3 class="chart-title">{{ $q['text'] }}</h3>
        <div class="chart-wrap"><canvas id="chart-q-{{ $q['order'] }}"></canvas></div>
      </div>
    @endforeach
  </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script src="{{ asset("js/theme.js") }}" defer></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    var colors = getComputedStyle(document.documentElement);
    var primary = colors.getPropertyValue('--color-action-primary').trim() || '#2f80ed';
    var qStats = @json($questionStatsJson);
    qStats.forEach(function(q) {
      var el = document.getElementById('chart-q-' + q.order);
      if (!el) return;
      var labels, data;
      if (q.type === 'radio' || q.type === 'checkbox' || q.type === 'select' || q.type === 'text') {
        labels = Object.keys(q.answers || {});
        data = Object.values(q.answers || {});
      } else if (q.type === 'star') {
        labels = ['1','2','3','4','5'];
        data = q.distribution || [0,0,0,0,0];
      } else if (q.type === 'number') {
        labels = ['min','avg','max'];
        data = [q.min ?? 0, q.avg ?? 0, q.max ?? 0];
      } else {
        return;
      }
      if (!labels.length) return;
      new Chart(el, {
        type: 'bar',
        data: { labels: labels, datasets: [{ label: q.text, data: data, backgroundColor: primary }] },
        options: { responsive: true, maintainAspectRatio: false, indexAxis: 'y' }
      });
    });
  });
</script>
@endpush
@endsection
