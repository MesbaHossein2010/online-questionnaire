<!-- resources/views/auth/login.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FMU Login</title>
    <style>
        :root{--bg:#121212;--card-bg:#1a1a1a;--text:#e0e0e0;--accent:#4caf50;--input-bg:#1f1f1f;--input-border:#333;--button-hover:#388e3c}*{box-sizing:border-box;margin:0;padding:0;font-family:"Segoe UI", Tahoma, Geneva, Verdana, sans-serif}body{background-color:var(--bg);color:var(--text);display:flex;justify-content:center;align-items:center;height:100vh}.login-card{background-color:var(--card-bg);padding:2rem;border-radius:12px;width:100%;max-width:400px;box-shadow:0 0 15px rgba(0,0,0,0.5)}.login-card h2{text-align:center;margin-bottom:1.5rem;color:var(--accent)}.login-card form{display:flex;flex-direction:column;gap:0.5rem}.login-card input{padding:0.8rem;border-radius:6px;border:1px solid var(--input-border);background-color:var(--input-bg);color:var(--text)}.login-card input::placeholder{color:#888}.login-card button{padding:0.8rem;border-radius:6px;border:none;background-color:var(--accent);color:#fff;font-weight:bold;cursor:pointer;transition:background 0.3s}.login-card button:hover{background-color:var(--button-hover)}.login-card .forgot{text-align:right;font-size:0.85rem;color:#888;text-decoration:none}.login-card .forgot:hover{color:var(--accent)}.error-msg{color:#f44336;font-size:0.85rem;margin-top:0.2rem}
    </style>
</head>
<body>
<div class="login-card">
    <h2>FMU Login</h2>
    <form method="POST" action="{{ route('auth.login.submit') }}">
        @csrf
        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
        @error('email')<div class="error-msg">{{ $message }}</div>@enderror
        <input type="password" name="password" placeholder="Password" required>
        @error('password')<div class="error-msg">{{ $message }}</div>@enderror
        <button type="submit">Login</button>
        @error('login_failed')<div class="error-msg">{{ $message }}</div>@enderror
    </form>
</div>
</body>
</html>
