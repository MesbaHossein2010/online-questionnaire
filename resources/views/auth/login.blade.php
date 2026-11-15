@extends('layouts.public')
@section('title', 'ورود به پیشخوان FMU')
@section('content')
<div style="text-align:center;padding:1rem 0;">
    <div style="width:64px;height:64px;margin:0 auto 1.5rem;background:var(--accent-light);border-radius:50%;display:flex;align-items:center;justify-content:center;">
        <svg viewBox="0 0 24 24" fill="none" stroke="var(--accent)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width:32px;height:32px;" aria-hidden="true">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
            <circle cx="12" cy="7" r="4"></circle>
        </svg>
    </div>
    <h1 class="form-title">پیشخوان FMU</h1>
    <p class="form-description" style="margin-bottom:2rem;">ورود به حساب کاربری</p>

    @if(session('login_error'))
        <div class="field-error" style="justify-content:center;margin-bottom:1rem;background:rgba(214,51,132,0.1);padding:0.75rem;border-radius:var(--radius-md);width:100%;">{{ session('login_error') }}</div>
    @endif
    @if(session('success'))
        <div class="field-error" style="justify-content:center;margin-bottom:1rem;background:rgba(52,168,83,0.1);color:var(--success);padding:0.75rem;border-radius:var(--radius-md);width:100%;">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="field-error" style="justify-content:center;margin-bottom:1rem;background:rgba(214,51,132,0.1);padding:0.75rem;border-radius:var(--radius-md);width:100%;">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="field-error" style="justify-content:center;margin-bottom:1rem;background:rgba(214,51,132,0.1);padding:0.75rem;border-radius:var(--radius-md);width:100%;">
            @foreach($errors->all() as $error)
                <div style="width:100%;">{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}" style="width:100%;max-width:380px;margin:0 auto;text-align:right;">
        @csrf
        <div style="margin-bottom:1rem;">
            <label for="login-email" style="display:block;margin-bottom:0.4rem;font-weight:500;font-size:0.9rem;color:var(--text);">ایمیل</label>
            <input type="email" name="email" id="login-email" placeholder="example@fmu.ac.ir" value="{{ old('email') }}" required
                style="width:100%;padding:0.875rem 1rem;border:1px solid var(--input-border);border-radius:var(--radius-md);background:var(--input-bg);color:var(--text);font-size:1rem;">
            @error('email')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <div style="margin-bottom:1.5rem;">
            <label for="login-password" style="display:block;margin-bottom:0.4rem;font-weight:500;font-size:0.9rem;color:var(--text);">رمز عبور</label>
            <input type="password" name="password" id="login-password" placeholder="••••••••" required
                style="width:100%;padding:0.875rem 1rem;border:1px solid var(--input-border);border-radius:var(--radius-md);background:var(--input-bg);color:var(--text);font-size:1rem;">
            @error('password')<div class="field-error">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">ورود</button>
    </form>
</div>
@endsection