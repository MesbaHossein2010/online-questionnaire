@extends('layouts.app')
@section('title', 'پاسخگویی شما با موفقیت ثبت شد')
@section('header', 'پاسخگویی شما با موفقیت ثبت شد')

@section('content')
    <div style="max-width:700px;margin:0 auto;text-align:center;">
        <div style="font-size:5rem;color:var(--accent);margin-bottom:1rem;">
            <svg viewBox="0 0 24 24" fill="currentColor" style="width:100%;height:100%;" aria-hidden="true">
                <path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/>
            </svg>
        </div>

        <h2 style="font-size:1.8rem;margin-bottom:1rem;color:var(--accent);">
            پاسخگویی شما با موفقیت ثبت شد
        </h2>

        <p style="color:var(--text-muted);margin-bottom:2rem;font-size:1.1rem;">
            از پاسخگویی شما سپاسگزاریم.<br>
            اطلاعات شما با موفقیت ذخیره شد.
        </p>

        <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
            <a href="{{ url('/dashboard') }}" class="btn">بازگشت به پیشخوان</a>
            <a href="{{ url('/forms/' . $form->unique_link) }}" class="btn btn-danger">مشاهده فرم</a>
        </div>
    </div>
@endsection