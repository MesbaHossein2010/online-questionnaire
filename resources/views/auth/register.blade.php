<!-- resources/views/auth/register.blade.php -->
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ثبت‌نام — پیشخوان FMU</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#121212;--card-bg:#1a1a1a;--text:#e0e0e0;--accent:#4caf50;--input-bg:#1f1f1f;--input-border:#333;--button-hover:#388e3c}
        *{box-sizing:border-box;margin:0;padding:0;font-family:"Vazirmatn","Segoe UI",Tahoma,sans-serif}
        body{background-color:var(--bg);color:var(--text);display:flex;justify-content:center;align-items:center;height:100vh}
        .register-card{background-color:var(--card-bg);padding:2.5rem;border-radius:12px;width:100%;max-width:420px;box-shadow:0 0 15px rgba(0,0,0,0.5)}
        .register-card h2{text-align:center;margin-bottom:0.5rem;color:var(--accent);font-size:1.6rem}
        .register-card .subtitle{text-align:center;color:#888;margin-bottom:1.5rem;font-size:0.9rem}
        .register-card form{display:flex;flex-direction:column;gap:0.8rem}
        .register-card label{font-size:0.85rem;color:#aaa;display:block;margin-bottom:0.2rem}
        .register-card input{padding:0.8rem;border-radius:6px;border:1px solid var(--input-border);background-color:var(--input-bg);color:var(--text);font-size:1rem}
        .register-card input::placeholder{color:#888}
        .register-card button{padding:0.8rem;border-radius:6px;border:none;background-color:var(--accent);color:#fff;font-weight:bold;cursor:pointer;transition:background 0.3s;font-size:1rem}
        .register-card button:hover{background-color:var(--button-hover)}
        .error-msg{color:#f44336;font-size:0.85rem}
        .alert{background:#3e2723;color:#ef9a9a;padding:0.8rem;border-radius:6px;margin-bottom:1rem;text-align:center}
        .switch-link{display:block;text-align:center;margin-top:1.5rem;font-size:0.9rem}
        .switch-link a{color:var(--accent);text-decoration:none}
        .switch-link a:hover{text-decoration:underline}
    </style>
</head>
<body>
<div class="register-card">
    <h2>ثبت‌نام</h2>
    <p class="subtitle">ساخت حساب کاربری FMU</p>

    @if(session('error'))
        <div class="alert" role="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert" role="alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}">
        @csrf
        <div>
            <label for="reg-name">نام</label>
            <input type="text" name="name" id="reg-name" placeholder="نام" value="{{ old('name') }}" required aria-label="نام">
            @error('name')<div class="error-msg" role="alert">{{ $message }}</div>@enderror
        </div>
        <div>
            <label for="reg-email">ایمیل</label>
            <input type="email" name="email" id="reg-email" placeholder="ایمیل" value="{{ old('email') }}" required aria-label="ایمیل">
            @error('email')<div class="error-msg" role="alert">{{ $message }}</div>@enderror
        </div>
        <div>
            <label for="reg-password">رمز عبور</label>
            <input type="password" name="password" id="reg-password" placeholder="رمز عبور" required aria-label="رمز عبور">
            @error('password')<div class="error-msg" role="alert">{{ $message }}</div>@enderror
        </div>
        <div>
            <label for="reg-password-confirm">تکرار رمز عبور</label>
            <input type="password" name="password_confirmation" id="reg-password-confirm" placeholder="تکرار رمز عبور" required aria-label="تکرار رمز عبور">
        </div>
        <button type="submit">ثبت‌نام</button>
    </form>

    <div class="switch-link">
        حساب دارید؟ <a href="{{ route('login') }}">ورود</a>
    </div>
</div>
</body>
</html>
