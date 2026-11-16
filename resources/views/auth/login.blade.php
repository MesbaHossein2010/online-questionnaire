@extends('layouts.public')

@section('title', 'ورود')

@section('content')
<div class="auth-card">
  <h1>ورود به حساب</h1>
  <p class="auth-subtitle">برای مدیریت فرم‌ها وارد شوید</p>

  @if($errors->any())
    <div class="alert alert-danger" role="alert">
      <ul class="error-list">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('login.attempt') }}" method="POST" novalidate>
    @csrf
    <div class="form-group">
      <label for="email" class="form-label">ایمیل</label>
      <input type="email" id="email" name="email" class="form-input" value="{{ old('email') }}" required autocomplete="email">
    </div>

    <div class="form-group">
      <label for="password" class="form-label">رمز عبور</label>
      <input type="password" id="password" name="password" class="form-input" required autocomplete="current-password">
    </div>

    <div class="form-group">
      <label class="option-label">
        <input type="checkbox" name="remember">
        <span>مرا به خاطر بسپار</span>
      </label>
    </div>

    <button type="submit" class="btn btn-primary">ورود</button>
  </form>
</div>
@endsection