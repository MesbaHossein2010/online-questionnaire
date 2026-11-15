@extends('layouts.public')
@section('title', $form->title)
@section('content')
<div class="form-header">
    <h1 class="form-title">{{ $form->title }}</h1>
    @if($form->description)
        <p class="form-description">{{ $form->description }}</p>
    @endif
</div>

<div class="intro-stats">
    @if($form->max_time)
        <div class="stat-card">
            <div class="stat-label">محدودیت زمان</div>
            <div class="stat-value">{{ $form->max_time }} دقیقه</div>
        </div>
    @endif
    <div class="stat-card">
        <div class="stat-label">تعداد سوالات</div>
        <div class="stat-value">{{ $form->questions->count() }}</div>
    </div>
    <div class="stat-card">
        <div class="stat-label">آمار ارسال</div>
        <div class="stat-value">{{ $form->submissions()->count() }}</div>
    </div>
</div>

<div style="text-align:center;">
    <a href="{{ url('/forms/' . $form->unique_link . '/fill') }}" class="btn btn-primary" style="min-width:250px;">شروع پر کردن فرم</a>
</div>
@endsection