@extends('layouts.app')
@section('title', 'تحلیل‌ها')
@section('header', 'تحلیل‌ها و آمار')

@section('content')
    <div class="stat-grid" style="margin-bottom:2rem;">
        <div class="stat-card">
            <h3>تعداد فرم‌ها</h3>
            <div class="val">{{ $forms->count() }}</div>
        </div>
        <div class="stat-card">
            <h3>مجموع ارسال‌ها</h3>
            <div class="val">{{ $totalSubmissions }}</div>
        </div>
        <div class="stat-card">
            <h3>فرم فعال</h3>
            <div class="val">{{ $activeForms }}</div>
        </div>
        <div class="stat-card">
            <h3>فرم غیرفعال</h3>
            <div class="val">{{ $inactiveForms }}</div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-bottom:2rem;" class="chart-grid">
        <div class="card">
            <h3 style="margin-bottom:1rem;color:var(--text-muted);">تعداد ارسال‌ها بر اساس فرم</h3>
            <canvas id="chartSubmissions" style="max-height:300px;direction:ltr;"></canvas>
        </div>
        <div class="card">
            <h3 style="margin-bottom:1rem;color:var(--text-muted);">وضعیت فرم‌ها</h3>
            <canvas id="chartStatus" style="max-height:300px;direction:ltr;"></canvas>
        </div>
    </div>

    <h2 style="margin-bottom:1rem;">فرم‌ها</h2>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th scope="col">عنوان فرم</th>
                <th scope="col">تعداد ارسال‌ها</th>
                <th scope="col">میانگین زمان (ثانیه)</th>
                <th scope="col">آخرین ارسال</th>
                <th scope="col">وضعیت</th>
                <th scope="col">عملیات</th>
            </tr>
            </thead>
            <tbody>
            @forelse($forms as $form)
                @php
                    $formStats = $form->submissions()->selectRaw('COUNT(*) as cnt, AVG(CAST(julianday(submitted_at) - julianday(created_at) as integer) * 86400) as avg_time')
                        ->first();
                    $lastSub = $form->submissions()->latest('submitted_at')->first();
                @endphp
                <tr>
                    <td>{{ $form->title }}</td>
                    <td>{{ $formStats->cnt ?? 0 }}</td>
                    <td>{{ $formStats->avg_time ? round($formStats->avg_time) . ' ثانیه' : '—' }}</td>
                    <td>{{ $lastSub?->submitted_at?->format('Y-m-d H:i') ?? '—' }}</td>
                    <td><span style="color:{{ $form->is_active ? 'var(--accent)' : 'var(--danger)' }}">{{ $form->is_active ? 'فعال' : 'غیرفعال' }}</span></td>
                    <td>
                        <a href="{{ route('dashboard.analytics.show', ['form_id' => $form->id]) }}" class="btn btn-sm" aria-label="مشاهده جزئیات تحلیل فرم {{ $form->title }}">جزئیات</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center;padding:2rem;">فرمی یافت نشد</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
<script>
(function() {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var isLight = document.documentElement.getAttribute('data-theme') === 'light';
    var accent = getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '#4caf50';
    var gridColor = isLight ? 'rgba(0,0,0,0.06)' : 'rgba(255,255,255,0.06)';
    var textCol = isLight ? '#1a1d23' : '#e0e0e0';
    var labels = @json($formLabels);
    var data = @json($formSubmissions);

    // Bar chart: submissions per form
    new Chart(document.getElementById('chartSubmissions'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'تعداد',
                data: data,
                backgroundColor: accent,
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            animation: reduced ? false : undefined,
            plugins: {
                title: { display: true, text: 'تعداد ارسال‌ها بر اساس فرم', color: textCol },
                legend: { display: false }
            },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: textCol } },
                y: { grid: { color: gridColor }, ticks: { color: textCol }, beginAtZero: true }
            }
        }
    });

    // Donut chart: active vs inactive
    new Chart(document.getElementById('chartStatus'), {
        type: 'doughnut',
        data: {
            labels: ['فعال', 'غیرفعال'],
            datasets: [{
                data: [@json($activeForms), @json($inactiveForms)],
                backgroundColor: [accent, isLight ? '#c62828' : '#f44336'],
                borderColor: isLight ? '#fff' : '#1a1a1a',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            animation: reduced ? false : undefined,
            plugins: {
                title: { display: true, text: 'وضعیت فرم‌ها', color: textCol },
                legend: { position: 'bottom', labels: { color: textCol } }
            }
        }
    });
})();
</script>
@endpush
