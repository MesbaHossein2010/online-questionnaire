@extends('layouts.app')
@section('title', 'تحلیل: ' . $form->title)
@section('header', 'تحلیل: ' . $form->title)

@section('content')
    <div class="stat-grid" style="margin-bottom:2rem;">
        <div class="stat-card">
            <h3>تعداد ارسال‌ها</h3>
            <div class="val">{{ $stats['total'] }}</div>
        </div>
        <div class="stat-card">
            <h3>نرخ تکمیل</h3>
            <div class="val">{{ $stats['total'] ? round(($completedCount / $stats['total']) * 100, 1) : 0 }}٪</div>
        </div>
        <div class="stat-card">
            <h3>میانگین امتیاز کل</h3>
            <div class="val">{{ $stats['avg_rating'] }}</div>
        </div>
        <div class="stat-card">
            <h3>آخرین ارسال</h3>
            <div class="val" style="font-size:1rem;">{{ $stats['last_submitted'] ?? '—' }}</div>
        </div>
    </div>

    <div style="display:flex;gap:0.5rem;margin-bottom:2rem;flex-wrap:wrap;">
        <a href="{{ route('dashboard.index') }}" class="btn btn-sm">بازگشت</a>
        <a href="{{ route('dashboard.forms.edit', ['id' => $form->id]) }}" class="btn btn-sm">ویرایش فرم</a>
        <a href="{{ url('/forms/' . $form->unique_link) }}" target="_blank" class="btn btn-sm">فرم عمومی</a>
    </div>

    <div class="card" style="margin-bottom:1rem;">
        <h3 style="margin-bottom:1rem;color:var(--text-muted);">توزیع زمانی ارسال‌ها (۳۰ روز اخیر)</h3>
        <canvas id="chartTime" style="max-height:250px;direction:ltr;"></canvas>
    </div>

    <h2 style="margin-bottom:1rem;">تفکیک پاسخ‌ها بر اساس سوال</h2>

    @forelse($questionStats as $qid => $qData)
        <div class="card" style="margin-bottom:1rem;">
            <h3 style="margin-bottom:1rem;">
                {{ $qData['order'] }}. {{ $qData['text'] }}
                <span style="color:var(--text-muted);font-size:0.85rem;">({{ $qData['type'] }})</span>
            </h3>

            @if($qData['type'] === 'radio' || $qData['type'] === 'select')
                <div style="display:flex;gap:2rem;flex-wrap:wrap;align-items:flex-start;">
                    <div style="flex:1;min-width:250px;display:flex;flex-direction:column;gap:0.5rem;">
                        @foreach($qData['answers'] as $answer => $count)
                            @php $pct = $qData['total'] ? round(($count / $qData['total']) * 100, 1) : 0; @endphp
                            <div>
                                <div style="display:flex;justify-content:space-between;margin-bottom:0.3rem;flex-wrap:wrap;gap:0.3rem;">
                                    <span>{{ is_array($answer) ? implode('، ', $answer) : $answer }}</span>
                                    <span style="color:var(--text-muted);">{{ $count }} پاسخ ({{ $pct }}٪)</span>
                                </div>
                                <div class="bar"><div class="bar-fill" style="width:{{ $pct }}%"></div></div>
                            </div>
                        @endforeach
                    </div>
                    <div style="flex:1;min-width:200px;max-width:350px;direction:ltr;">
                        <canvas id="pie-{{ $qData['order'] }}" style="max-height:250px;"></canvas>
                    </div>
                </div>

            @elseif($qData['type'] === 'checkbox')
                <div style="display:flex;flex-direction:column;gap:0.5rem;">
                    @foreach($qData['answers'] as $answer => $count)
                        @php $pct = $qData['total'] ? round(($count / $qData['total']) * 100, 1) : 0; @endphp
                        <div style="display:flex;align-items:center;gap:1rem;">
                            <div style="flex:1;">
                                <div style="display:flex;justify-content:space-between;margin-bottom:0.3rem;flex-wrap:wrap;gap:0.3rem;">
                                    <span>{{ is_array($answer) ? implode('، ', $answer) : $answer }}</span>
                                    <span style="color:var(--text-muted);">{{ $count }} نفر ({{ $pct }}٪)</span>
                                </div>
                                <div class="bar"><div class="bar-fill" style="width:{{ $pct }}%"></div></div>
                            </div>
                        </div>
                    @endforeach
                </div>

            @elseif($qData['type'] === 'star')
                <div style="display:flex;gap:2rem;align-items:center;flex-wrap:wrap;">
                    <div style="text-align:center;padding:1rem 0;">
                        <div style="font-size:3rem;color:#f44336;">{{ $qData['avg_rating'] }}</div>
                        <div style="color:var(--text-muted);">میانگین از ۵ | تعداد پاسخ‌ها: {{ $qData['total'] }}</div>
                    </div>
                    <div style="flex:1;min-width:200px;direction:ltr;">
                        <canvas id="star-{{ $qData['order'] }}" style="max-height:200px;"></canvas>
                    </div>
                </div>

            @elseif($qData['type'] === 'number')
                <div class="stat-grid" style="margin:0;">
                    <div class="stat-card">
                        <h3>میانگین</h3>
                        <div class="val" style="font-size:1.5rem;">{{ $qData['avg'] ?? '—' }}</div>
                    </div>
                    <div class="stat-card">
                        <h3>کمترین</h3>
                        <div class="val" style="font-size:1.5rem;">{{ $qData['min'] ?? '—' }}</div>
                    </div>
                    <div class="stat-card">
                        <h3>بیشترین</h3>
                        <div class="val" style="font-size:1.5rem;">{{ $qData['max'] ?? '—' }}</div>
                    </div>
                </div>

            @elseif($qData['type'] === 'priority_rearrange')
                <div style="color:var(--text-muted);">تعداد پاسخ‌ها: {{ $qData['total'] }}</div>

            @else
                <div style="color:var(--text-muted);">
                    <p>تعداد پاسخ‌ها: {{ $qData['total'] }}</p>
                    @if($qData['answers'] && $qData['total'])
                        <div style="margin-top:1rem;display:flex;flex-direction:column;gap:0.5rem;">
                            @foreach(array_slice($qData['answers'], 0, 5) as $answer => $count)
                                <div>
                                    <div style="display:flex;justify-content:space-between;margin-bottom:0.3rem;flex-wrap:wrap;gap:0.3rem;">
                                        <span style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">{{ is_array($answer) ? implode('، ', $answer) : $answer }}</span>
                                        <span style="color:var(--text-muted);">{{ $count }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @empty
        <p style="color:var(--text-muted);">هیچ سوالی تعریف نشده</p>
    @endforelse
@endsection

@push('scripts')
<script>
(function() {
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var isLight = document.documentElement.getAttribute('data-theme') === 'light';
    var accent = getComputedStyle(document.documentElement).getPropertyValue('--accent').trim() || '#4caf50';
    var gridColor = isLight ? 'rgba(0,0,0,0.06)' : 'rgba(255,255,255,0.06)';
    var textCol = isLight ? '#1a1d23' : '#e0e0e0';

    // Time distribution histogram
    var dayLabels = @json($dayLabels);
    var timeDist = @json($timeDist);
    // Build day-keyed map from timeDist (keyed by Y-m-d), align to dayLabels
    var distMap = {};
    @foreach($timeDist as $k => $v)
        distMap["{{ $k }}"] = {{ $v }};
    @endforeach
    var timeData = dayLabels.map(function(d) { return distMap[d] || 0; });

    new Chart(document.getElementById('chartTime'), {
        type: 'bar',
        data: {
            labels: dayLabels,
            datasets: [{
                label: 'تعداد',
                data: timeData,
                backgroundColor: accent,
                borderRadius: 2
            }]
        },
        options: {
            responsive: true,
            animation: reduced ? false : undefined,
            plugins: {
                title: { display: false },
                legend: { display: false }
            },
            scales: {
                x: { grid: { color: gridColor }, ticks: { color: textCol, maxRotation: 45 } },
                y: { grid: { color: gridColor }, ticks: { color: textCol }, beginAtZero: true }
            }
        }
    });

    // Per-question charts
    @foreach($questionStats as $qid => $qData)
        @if($qData['type'] === 'radio' || $qData['type'] === 'select')
        (function() {
            var canvas = document.getElementById('pie-{{ $qData['order'] }}');
            if (!canvas) return;
            var answers = @json($qData['answers']);
            var labels = Object.keys(answers);
            var data = Object.values(answers);
            var palette = ['{{ $accent }}','#ff9800','#2196f3','#9c27b0','#4caf50','#f44336','#00bcd4','#ff5722'];
            new Chart(canvas, {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{ data: data, backgroundColor: labels.map(function(_, i) { return palette[i % palette.length]; }), borderWidth: 1 }]
                },
                options: {
                    responsive: true,
                    animation: reduced ? false : undefined,
                    plugins: {
                        title: { display: true, text: 'تقسیم پاسخ‌ها', color: "{{ $textCol }}" },
                        legend: { position: 'bottom', labels: { color: "{{ $textCol }}" } }
                    }
                }
            });
        })();
        @endif
        @if($qData['type'] === 'star')
        (function() {
            var canvas = document.getElementById('star-{{ $qData['order'] }}');
            if (!canvas) return;
            var starLabels = ['۱','۲','۳','۴','۵'];
            var dist = @json($qData['distribution'] ?? [0,0,0,0,0]);
            new Chart(canvas, {
                type: 'bar',
                data: {
                    labels: starLabels,
                    datasets: [{
                        label: 'تعداد',
                        data: dist,
                        backgroundColor: '#f44336',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    animation: reduced ? false : undefined,
                    plugins: {
                        title: { display: true, text: 'توزیع امتیاز', color: "{{ $textCol }}" },
                        legend: { display: false }
                    },
                    scales: {
                        x: { grid: { color: "{{ $gridColor }}" }, ticks: { color: "{{ $textCol }}" } },
                        y: { grid: { color: "{{ $gridColor }}" }, ticks: { color: "{{ $textCol }}" }, beginAtZero: true }
                    }
                }
            });
        })();
        @endif
    @endforeach
})();
</script>
@endpush
