@extends('layouts.app')
@section('title', 'ایجاد فرم جدید')
@section('header', 'فرم جدید')

@section('content')
    <div class="card" style="max-width: 600px;">
        <h2 style="margin-bottom:1rem;">ایجاد فرم جدید</h2>
        <form method="POST" action="{{ route('dashboard.forms.store') }}">
            @csrf
            <div class="form-group">
                <label for="form-title">عنوان فرم <span style="color: var(--danger);">*</span></label>
                <input type="text" name="title" id="form-title" required value="{{ old('title') }}" placeholder="مثلاً: نظرسنجی دانشجویان" aria-required="true">
                @error('title')<div class="field-error" role="alert">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="form-description">توضیحات</label>
                <textarea name="description" id="form-description" rows="4" placeholder="توضیح مختصر درباره فرم...">{{ old('description') }}</textarea>
                @error('description')<div class="field-error" role="alert">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="form-max-time">محدودیت زمان (دقیقه)</label>
                <input type="number" name="max_time" id="form-max-time" min="1" value="{{ old('max_time') }}">
                <small style="color: var(--text-muted);">در صورت خالی بودن، بدون محدودیت</small>
                @error('max_time')<div class="field-error" role="alert">{{ $message }}</div>@enderror
            </div>
            <div style="display: flex; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="submit" class="btn">ایجاد</button>
                <a href="{{ route('dashboard.index') }}" class="btn btn-danger">انصراف</a>
            </div>
        </form>
    </div>
@endsection