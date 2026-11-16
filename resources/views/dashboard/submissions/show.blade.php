@extends('layouts.app')

@section('title', 'جزئیات پاسخ')

@section('content')
<div class="panel-header">
    <div>
        <h1 class="panel-title">پاسخ ثبت شده در {{ $submission->submitted_at->format('Y/m/d H:i') }}</h1>
        @if($submission->ip)
            <p class="meta-label">IP: <span dir="ltr" class="font-mono">{{ $submission->ip }}</span></p>
        @endif
    </div>
    <div class="actions-row">
        <a href="{{ route('dashboard.submissions', $submission->form_id) }}" class="btn btn-sm">بازگشت</a>
        <form action="{{ route('dashboard.submissions.destroy', $submission->id) }}" method="POST" data-confirm="آیا از حذف این پاسخ اطمینان دارید؟" class="d-inline">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">حذف</button>
        </form>
    </div>
</div>

<div class="panel">
    <h2 class="panel-title">پاسخ‌های ثبت شده</h2>

    @if($submission->answers->isEmpty())
        <p class="empty-state">پاسخی ثبت نشده است.</p>
    @else
        @foreach($submission->answers as $answer)
            <div class="question-card">
                <div class="question-header">
                    <p class="question-text">
                        {{ $answer->question->text ?? 'سوال حذف شده' }}
                        <span class="meta-label">({{ $answer->question->type ?? 'نامشخص' }})</span>
                    </p>
                </div>
                <div class="question-body">
                    @php
                        $value = $answer->answer_value;
                        if (is_array($value)) {
                            $value = implode('، ', $value);
                        } elseif (is_string($value) && strlen($value) > 200) {
                            $value = substr($value, 0, 200) . '…';
                        }
                    @endphp
                    <p class="answer-display">{{ $value ?: '—' }}</p>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection