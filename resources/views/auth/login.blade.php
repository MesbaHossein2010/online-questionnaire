<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود به پیشخوان FMU</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#121212;--card-bg:#1a1a1a;--text:#e0e0e0;--accent:#4caf50;--input-bg:#1f1f1f;--input-border:#333;--button-hover:#388e3c}
        *{box-sizing:border-box;margin:0;padding:0;font-family:"Vazirmatn","Segoe UI",Tahoma,sans-serif}
        body{background-color:var(--bg);color:var(--text);display:flex;justify-content:center;align-items:center;height:100vh}
        .login-card{background-color:var(--card-bg);padding:2.5rem;border-radius:12px;width:100%;max-width:420px;box-shadow:0 0 15px rgba(0,0,0,0.5)}
        .login-card h2{text-align:center;margin-bottom:0.5rem;color:var(--accent);font-size:1.6rem}
        .login-card .subtitle{text-align:center;color:#888;margin-bottom:1.5rem;font-size:0.9rem}
        .login-card form{display:flex;flex-direction:column;gap:0.8rem}
        .login-card input{padding:0.8rem;border-radius:6px;border:1px solid var(--input-border);background-color:var(--input-bg);color:var(--text);font-size:1rem}
        .login-card input::placeholder{color:#888}
        .login-card button{padding:0.8rem;border-radius:6px;border:none;background-color:var(--accent);color:#fff;font-weight:bold;cursor:pointer;transition:background 0.3s;font-size:1rem}
        .login-card button:hover{background-color:var(--button-hover)}
        .error-msg{color:#f44336;font-size:0.85rem}
        .alert{background:#3e2723;color:#ef9a9a;padding:0.8rem;border-radius:6px;margin-bottom:1rem;text-align:center}
        .switch-link{display:block;text-align:center;margin-top:1.5rem;font-size:0.9rem}
        .switch-link a{color:var(--accent);text-decoration:none}
        .switch-link a:hover{text-decoration:underline}
    </style>
</head>
<body>
<div class="login-card">
    <h2>پیشخوان FMU</h2>
    <p class="subtitle">ورود به حساب کاربری</p>

    @if(session('login_error'))
        <div class="alert" role="alert">{{ session('login_error') }}</div>
    @endif

    @if(session('success'))
        <div class="alert" role="alert" style="background:#1b3a1b;color:#a5d6a7">{{ session('success') }}</div>
    @endif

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

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf
        <div>
            <label for="login-email" class="sr-only">ایمیل</label>
            <input type="email" name="email" id="login-email" placeholder="ایمیل" value="{{ old('email') }}" required aria-label="ایمیل">
            @error('email')<div class="error-msg" role="alert">{{ $message }}</div>@enderror
        </div>
        <div>
            <label for="login-password" class="sr-only">رمز عبور</label>
            <input type="password" name="password" id="login-password" placeholder="رمز عبور" required aria-label="رمز عبور">
            @error('password')<div class="error-msg" role="alert">{{ $message }}</div>@enderror
        </div>
        <button type="submit">ورود</button>
    </form>
<div class="switch-link">
        حساب ندارید؟ <a href="{{ route('register') }}">ثبت‌نام</a>
    </div>
</div>
</body>
</html>