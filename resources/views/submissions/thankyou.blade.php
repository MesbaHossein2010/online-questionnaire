@extends('layouts.public')
@section('title', 'پاسخگویی شما با موفقیت ثبت شد')
@section('content')
<div style="text-align:center;padding:1rem 0;">
    <div class="thankyou-icon" role="img" aria-label="تأیید">
        <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
            <circle cx="50" cy="50" r="46" stroke="var(--success)" stroke-width="4" fill="none"/>
            <path d="M30 50 L45 65 L72 38" stroke="var(--success)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
        </svg>
    </div>
    <h1 class="thankyou-title">پاسخگویی شما با موفقیت ثبت شد</h1>
    <p class="thankyou-text">
        از پاسخگویی شما سپاسگزاریم.<br>
        اطلاعات شما با موفقیت ذخیره شد.
    </p>
    <div class="thankyou-actions">
        <a href="{{ url('/dashboard') }}" class="btn btn-primary">بازگشت به پیشخوان</a>
        <a href="{{ url('/forms/' . $form->unique_link) }}" class="btn btn-secondary">مشاهده فرم</a>
    </div>
</div>
@endsection