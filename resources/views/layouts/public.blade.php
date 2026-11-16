<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'پرسشنامه آنلاین')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/uiux.js') }}"></script>
</head>
<body class="public-body">
    <a class="skip-link" href="#main-content">پرش به محتوای اصلی</a>

    <div class="public-header">
        <button data-theme-toggle class="theme-toggle" type="button" aria-label="تغییر تم">
            <span class="theme-icon" aria-hidden="true">◐</span>
        </button>
    </div>

    <main id="main-content" class="public-main" tabindex="-1">
        @yield('content')
    </main>

    <footer class="public-footer">
        <p class="footer-note">پرسشنامه آنلاین — تمام پاسخ‌ها محرمانه است.</p>
    </footer>

    @stack('scripts')
</body>
</html>
