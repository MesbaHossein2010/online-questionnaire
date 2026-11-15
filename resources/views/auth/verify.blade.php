<!-- resources/views/auth/verify.blade.php -->
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تأیید ایمیل — پیشخوان FMU</title>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#121212;--card-bg:#1a1a1a;--text:#e0e0e0;--accent:#4caf50;--input-bg:#1f1f1f;--input-border:#333;--button-hover:#388e3c}
        *{box-sizing:border-box;margin:0;padding:0;font-family:"Vazirmatn","Segoe UI",Tahoma,sans-serif}
        body{background-color:var(--bg);color:var(--text);display:flex;justify-content:center;align-items:center;height:100vh}
        .verify-card{background-color:var(--card-bg);padding:2.5rem;border-radius:12px;width:100%;max-width:480px;box-shadow:0 0 15px rgba(0,0,0,0.5)}
        .verify-card h2{text-align:center;margin-bottom:0.5rem;color:var(--accent);font-size:1.6rem}
        .verify-card .subtitle{text-align:center;color:#888;margin-bottom:1.5rem;font-size:0.9rem}
        .token-box{background:var(--input-bg);border:1px solid var(--input-border);border-radius:6px;padding:1rem;text-align:center;font-size:1.1rem;word-break:break-all;margin-bottom:1.5rem}
        .token-box .label{display:block;font-size:0.8rem;color:#888;margin-bottom:0.5rem}
        .token-box .token{font-family:monospace;color:var(--accent)}
        .verify-card a.verify-link{display:block;text-align:center;padding:0.8rem;border-radius:6px;background-color:var(--accent);color:#fff;font-weight:bold;cursor:pointer;text-decoration:none;transition:background 0.3s}
        .verify-card a.verify-link:hover{background-color:var(--button-hover)}
        .hint{color:#888;font-size:0.8rem;margin-top:1rem;text-align:center}
    </style>
</head>
<body>
<div class="verify-card">
    <h2>تأیید ایمیل</h2>
    <p class="subtitle">برای فعال‌سازی حساب، لینک زیر را باز کنید</p>

    <div class="token-box">
        <span class="label">کد تأیید</span>
        <span class="token">{{ $token }}</span>
    </div>

    <a class="verify-link" href="{{ route('verify.email', ['token' => $token]) }}">تأیید ایمیل</a>

    <p class="hint">اگر لینک کار نکرد، کد را کپی کرده و به آدرس /verify-email/{token} بروید</p>
</div>
</body>
</html>
