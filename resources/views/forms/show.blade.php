@extends('layouts.app')
@section('title', $form->title)
@section('header', $form->title)

@section('content')
    <div class="card" style="margin-bottom:1rem;">
        @if($form->description)
            <p style="color:var(--text-muted);margin-bottom:1rem;line-height:1.8;">{{ $form->description }}</p>
        @endif
        <div style="display:flex;gap:2rem;flex-wrap:wrap;align-items:center;">
            <div>
                <strong>لینک فرم:</strong>
                <code style="direction:ltr;display:inline-block;margin-right:0.5rem;background:var(--input-bg);padding:0.2rem 0.5rem;border-radius:4px;font-size:0.85rem;">{{ url('/forms/' . $form->unique_link) }}</code>
            </div>
            <div><strong>وضعیت:</strong> <span style="color:{{ $form->is_active ? '#4caf50' : '#f44336' }}">{{ $form->is_active ? 'فعال' : 'غیرفعال' }}</span></div>
            <div><strong>تعداد ارسال‌ها:</strong> {{ $form->submissions()->count() }}</div>
        </div>
    </div>

    <div class="card" style="margin-bottom:1rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:0.5rem;">
            <h3>سوالات</h3>
            <a href="{{ route('dashboard.forms.edit', ['id' => $form->id]) }}" class="btn btn-sm">ویرایش</a>
        </div>
        @forelse($form->questions as $question)
            <div style="padding:0.8rem 0;border-bottom:1px solid #2a2a2a;">
                <div style="display:flex;align-items:flex-start;gap:0.5rem;flex-wrap:wrap;">
                    <strong>{{ $question->order }}. {{ $question->text }}</strong>
                    <span style="color:var(--text-muted);font-size:0.85rem;">
                        ({{ $question->type }})
                    </span>
                    @if($question->is_required)
                        <span style="color:var(--danger);font-size:0.85rem;" title="الزامی">*</span>
                    @endif
                </div>
                @if($question->options)
                    <div style="color:var(--text-muted);font-size:0.85rem;margin-top:0.3rem;">
                        گزینه‌ها: {{ implode('، ', $question->options) }}
                    </div>
                @endif
            </div>
        @empty
            <p style="color:var(--text-muted);">هیچ سوالی تعریف نشده</p>
        @endforelse
    </div>

    <div style="display:flex;gap:0.5rem;margin-bottom:1rem;flex-wrap:wrap;">
        <a href="{{ url('/forms/' . $form->unique_link) }}" target="_blank" class="btn">مشاهده فرم عمومی</a>
        <a href="{{ route('dashboard.analytics.show', ['form_id' => $form->id]) }}" class="btn">تحلیل‌ها</a>
        <a href="{{ route('dashboard.index') }}" class="btn btn-danger">بازگشت</a>
    </div>
@endsection