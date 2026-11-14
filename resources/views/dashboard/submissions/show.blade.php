@extends('layouts.app')
@section('title', 'جزئیات پاسخ')
@section('header', 'جزئیات پاسخ')
@section('content')
    <div class="card" style="margin-bottom:1.5rem;">
        <div style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <h3 style="margin:0 0 0.5rem;">پاسخ ثبت شده در {{ $submission->submitted_at->format('Y/m/d H:i') }}</h3>
                @if ($submission->ip)
                    <p style="color:var(--text-muted);margin:0;">IP: <span style="direction:ltr;font-family:monospace;">{{ $submission->ip }}</span></p>
                @endif
            </div>
            <div style="display:flex;gap:0.5rem;">
                <a href="{{ route('dashboard.submissions', $submission->form_id) }}" class="btn btn-sm">بازگشت</a>
                <form action="{{ route('dashboard.submissions.destroy', $submission->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این پاسخ اطمینان دارید؟')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                </form>
            </div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">پاسخ‌های ثبت شده</h3>

        @if ($submission->answers->isEmpty())
            <p style="color:var(--text-muted);">پاسخی ثبت نشده است.</p>
        @else
            @foreach ($submission->answers as $answer)
                <div style="padding:1rem 0;border-bottom:1px solid var(--input-border);">
                    <div style="font-weight:600;margin-bottom:0.5rem;color:var(--text);">
                        {{ $answer->question->text ?? 'سوال حذف شده' }}
                        <span style="font-weight:normal;color:var(--text-muted);font-size:0.85rem;">({{ $answer->question->type ?? 'نامشخص' }})</span>
                    </div>
                    <div style="color:var(--text-muted);line-height:1.6;">
                        @php
                            $value = $answer->answer_value;
                            if (is_array($value)) {
                                $value = implode('، ', $value);
                            } elseif (is_string($value) && strlen($value) > 200) {
                                $value = substr($value, 0, 200) . '…';
                            }
                        @endphp
                        {{ $value ?: '—' }}
                    </div>
                </div>
            @endforeach
        @endif
    </div>
@endsection