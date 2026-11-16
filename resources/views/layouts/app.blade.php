<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'داشبورد پرسشنامه آنلاین')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/tokens.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/uiux.js') }}"></script>
</head>
<body class="app-body">
    <a class="skip-link" href="#main-content">پرش به محتوای اصلی</a>

    <div class="app-shell">
        <aside class="sidebar" id="sidebar" aria-label="ناوبری اصلی">
            <div class="sidebar-logo">
                <a href="{{ route('dashboard.index') }}" class="sidebar-brand">
                    <span class="brand-icon" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                    </span>
                    <span class="brand-text">پرسشنامه آنلاین</span>
                </a>
                <button class="sidebar-close" data-sidebar-close aria-label="بستن منو">✕</button>
            </div>

            <nav class="sidebar-nav" aria-label="منوی اصلی">
                <a class="sidebar-item {{ request()->routeIs('dashboard.index') ? 'active' : '' }}" href="{{ route('dashboard.index') }}">
                    <span class="nav-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                    </span>
                    <span class="nav-label">داشبورد</span>
                </a>
                <a class="sidebar-item {{ request()->routeIs('dashboard.forms.*') ? 'active' : '' }}" href="{{ route('dashboard.forms') }}">
                    <span class="nav-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </span>
                    <span class="nav-label">فرم‌ها</span>
                </a>
                <a class="sidebar-item {{ request()->routeIs('dashboard.analytics.*') ? 'active' : '' }}" href="{{ route('dashboard.analytics') }}">
                    <span class="nav-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    </span>
                    <span class="nav-label">تحلیل‌ها</span>
                </a>
                <a class="sidebar-item {{ request()->routeIs('dashboard.submissions.*') ? 'active' : '' }}" href="{{ route('dashboard.forms') }}">
                    <span class="nav-icon" aria-hidden="true">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </span>
                    <span class="nav-label">ارسال‌ها</span>
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="user-info">
                    <div class="user-avatar" aria-hidden="true">
                        {{ substr(request()->user()->name ?? '', 0, 1) }}
                    </div>
                    <div class="user-meta">
                        <span class="user-name">{{ request()->user()->name ?? '' }}</span>
                        <span class="user-email">{{ request()->user()->email ?? '' }}</span>
                    </div>
                </div>
                <a class="sidebar-logout" href="{{ route('logout') }}" onclick="event.preventDefault(); document.querySelector('form.logout-form').submit();">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    خروج
                </a>
                <form class="logout-form d-none" action="{{ route('logout') }}" method="POST">
                    @csrf
                </form>
            </div>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <button class="hamburger" data-sidebar-toggle aria-label="باز کردن منو">
                    <span aria-hidden="true">☰</span>
                </button>
                <h1 class="topbar-title">@yield('page-title', 'داشبورد')</h1>
                <div class="topbar-actions">
                    <button data-theme-toggle class="theme-toggle" type="button" aria-label="تغییر تم">
                        <span class="theme-icon" aria-hidden="true">◐</span>
                    </button>
                </div>
            </header>

            <main id="main-content" class="content-area" tabindex="-1">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <strong>خطاها:</strong>
                        <ul class="error-list">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
