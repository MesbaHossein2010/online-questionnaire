@extends('layouts.app')
@section('title', $form->title)
@section('header', 'شروع پر کردن فرم')

@section('content')
    <div style="max-width:700px;margin:0 auto;text-align:center;">
        <h1 style="font-size:2rem;color:var(--accent);margin-bottom:1rem;">{{ $form->title }}</h1>
        @if($form->description)
            <p style="color:var(--text-muted);line-height:1.8;margin-bottom:2rem;">{{ $form->description }}</p>
        @endif

        <div class="card" style="text-align:right;margin-bottom:2rem;">
            <h3 style="margin-bottom:1rem;">اطلاعات فرم</h3>
            <div style="display:flex;flex-wrap:wrap;gap:1.5rem;justify-content:center;">
                @if($form->max_time)
                    <div style="background:var(--input-bg);padding:1rem;border-radius:8px;min-width:150px;">
                        <div style="color:var(--text-muted);font-size:0.85rem;">محدودیت زمان</div>
                        <div style="font-size:1.5rem;font-weight:700;color:var(--accent);">{{ $form->max_time }} دقیقه</div>
                    </div>
                @endif
                <div style="background:var(--input-bg);padding:1rem;border-radius:8px;min-width:150px;">
                    <div style="color:var(--text-muted);font-size:0.85rem;">تعداد سوالات</div>
                    <div style="font-size:1.5rem;font-weight:700;color:var(--accent);">{{ $form->questions->count() }}</div>
                </div>
                <div style="background:var(--input-bg);padding:1rem;border-radius:8px;min-width:150px;">
                    <div style="color:var(--text-muted);font-size:0.85rem;">آمار ارسال</div>
                    <div style="font-size:1.5rem;font-weight:700;color:var(--accent);">{{ $form->submissions()->count() }}</div>
                </div>
            </div>
        </div>

        <a href="{{ url('/forms/' . $form->unique_link . '/fill') }}" class="btn" style="padding:1rem 2rem;font-size:1.1rem;min-width:250px;">شروع پر کردن فرم</a>

        <p style="margin-top:2rem;color:var(--text-muted);font-size:0.85rem;">
            با ارسال فرم، شما با قوانین و مقررات موافقت می‌کنید.
        </p>
    </div>
@endsection