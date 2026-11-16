<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'پیشخوان FMU')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #121212;
            --sidebar-bg: #1a1a1a;
            --text: #e0e0e0;
            --text-muted: #aaa;
            --accent: #4caf50;
            --accent-hover: #388e3c;
            --hover: #333;
            --danger: #f44336;
            --danger-hover: #d32f2f;
            --warning: #f44336;
            --card-bg: #1a1a1a;
            --input-bg: #2a2a2a;
            --input-border: #333;
            --sidebar-width: 220px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Vazirmatn", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        html { scroll-behavior: smooth; }

        body {
            display: flex;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* Focus states for accessibility */
        *:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        /* Skip link for keyboard navigation */
        .skip-link {
            position: absolute;
            top: -40px;
            right: 0;
            background: var(--accent);
            color: #fff;
            padding: 0.5rem 1rem;
            z-index: 100;
            transition: top 0.3s;
        }
        .skip-link:focus {
            top: 0;
        }

        .sidebar {
            width: var(--sidebar-width);
            min-width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            position: fixed;
            top: 0;
            right: 0;
            left: auto;
            height: 100vh;
            z-index: 10;
            overflow-y: auto;
        }

        .sidebar a {
            color: var(--text);
            text-decoration: none;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            transition: background 0.3s;
            display: block;
        }

        .sidebar a:hover,
        .sidebar a:focus-visible {
            background-color: var(--hover);
        }

        .sidebar a.active {
            background-color: var(--hover);
            color: var(--accent);
            font-weight: 600;
        }

        .sidebar .logo {
            font-size: 1.4rem;
            font-weight: bold;
            color: var(--accent);
            margin-bottom: 2rem;
            text-align: center;
            letter-spacing: 2px;
        }

        .main {
            flex: 1;
            padding: 2rem;
            margin-right: var(--sidebar-width);
            min-height: 100vh;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        header h1 {
            font-size: 1.6rem;
        }

        header .logout-btn {
            background-color: var(--accent);
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 0.9rem;
        }

        header .logout-btn:hover,
        header .logout-btn:focus-visible {
            background-color: var(--accent-hover);
        }

        /* Tables */
        .table-wrap {
            overflow-x: auto;
            border-radius: 8px;
            background-color: var(--sidebar-bg);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--sidebar-bg);
        }

        th, td {
            padding: 0.8rem 1rem;
            text-align: right;
        }

        th {
            background-color: var(--hover);
            font-weight: 600;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        tr:nth-child(even) {
            background-color: #1f1f1f;
        }

        tr:hover {
            background-color: #2a2a2a;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 6px;
            text-decoration: none;
            transition: background 0.2s, transform 0.1s;
            cursor: pointer;
            font-size: 0.95rem;
            line-height: 1.4;
        }
        .btn:hover,
        .btn:focus-visible { background: var(--accent-hover); }
        .btn:active { transform: scale(0.98); }
        .btn-danger { background: var(--danger); }
        .btn-danger:hover,
        .btn-danger:focus-visible { background: var(--danger-hover); }
        .btn-sm { padding: 0.3rem 0.6rem; font-size: 0.85rem; }

        /* Forms */
        .form-group { margin-bottom: 1rem; }
        .form-group label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: 500;
            color: var(--text);
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid var(--input-border);
            border-radius: 6px;
            background: var(--input-bg);
            color: var(--text);
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            outline: none;
            border-color: var(--accent);
        }
        .form-group input::placeholder, .form-group textarea::placeholder {
            color: var(--text-muted);
        }
        .form-group .field-error {
            color: var(--danger);
            font-size: 0.85rem;
            margin-top: 0.3rem;
        }

        .alert { padding: 1rem; border-radius: 6px; margin-bottom: 1rem; }
        .alert-success { background: #1b5e20; color: #a5d6a7; }
        .alert-error { background: #3e2723; color: #ef9a9a; }

        .card {
            background: var(--card-bg);
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        .stat-card {
            background: var(--card-bg);
            border-radius: 8px;
            padding: 1rem;
        }
        .stat-card h3 { font-size: 0.9rem; color: var(--text-muted); margin-bottom: 0.3rem; }
        .stat-card .val { font-size: 2rem; font-weight: 700; color: var(--accent); }
        .bar { height: 20px; background: #333; border-radius: 4px; overflow: hidden; margin: 0.3rem 0; }
        .bar-fill { height: 100%; background: var(--accent); transition: width 0.3s; }

        /* Modal */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.7);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .modal-overlay.open { display: flex; }
        .modal-card {
            background: var(--card-bg);
            border-radius: 12px;
            width: 100%;
            max-width: 600px;
            max-height: 90vh;
            overflow: auto;
            padding: 1.5rem;
            box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        }
        .modal-card h3 { margin-bottom: 1rem; }

        /* Modal close button */
        .modal-close {
            background: none;
            border: none;
            color: var(--text-muted);
            font-size: 1.5rem;
            cursor: pointer;
            padding: 0.2rem;
            line-height: 1;
            position: absolute;
            top: 1rem;
            left: 1rem;
        }
        .modal-close:hover { color: var(--text); }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-width: 100%;
                height: auto;
                padding: 1rem;
                flex-direction: row;
                flex-wrap: wrap;
                align-items: center;
                position: static;
            }
            .sidebar .logo {
                margin-bottom: 0.5rem;
                margin-right: auto;
                font-size: 1.2rem;
            }
            .sidebar a {
                padding: 0.4rem 0.8rem;
                font-size: 0.9rem;
            }
            .main {
                margin-right: 0;
                padding: 1rem;
            }
            header {
                flex-direction: column;
                align-items: flex-start;
            }
            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .table-wrap {
                font-size: 0.85rem;
            }
            th, td {
                padding: 0.5rem 0.6rem;
            }
            .modal-card {
                max-height: 85vh;
                padding: 1rem;
            }
        }

        @media (max-width: 480px) {
            .stat-grid {
                grid-template-columns: 1fr;
            }
        }
        [data-theme="light"] {
            --bg: #f5f6fa;
            --sidebar-bg: #fff;
            --text: #1a1d23;
            --text-muted: #5f6368;
            --accent: #2e7d32;
            --accent-hover: #1b5e20;
            --hover: #e8eaed;
            --danger: #c62828;
            --danger-hover: #8e0000;
            --warning: #f57c00;
            --card-bg: #fff;
            --input-bg: #f8f9fa;
            --input-border: #ccc;
        }
        body {
            transition: background-color 0.3s, color 0.3s;
        }
        .theme-toggle {
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 200;
            background: var(--card-bg);
            border: 1px solid var(--input-border);
            border-radius: 6px;
            padding: 0.4rem 0.8rem;
            cursor: pointer;
            font-size: 0.9rem;
            color: var(--text);
        }
        .theme-toggle:hover { background: var(--hover); }
        </style>
</head>
<body>
<script src="{{ asset('js/theme.js') }}"></script>
<a href="#main-content" class="skip-link">پرش به محتوای اصلی</a>
<button class="theme-toggle" aria-label="تغییر تم روشن/تاریک" data-theme-toggle>🌗</button>
<div class="sidebar">
    <div class="logo">FMU</div>
    <a href="{{ route('dashboard.index') }}" class="{{ request()->routeIs('dashboard.index') ? 'active' : '' }}">پیشخوان</a>
    <a href="{{ route('dashboard.forms.create') }}" class="{{ request()->routeIs('dashboard.forms.create') ? 'active' : '' }}">فرم جدید</a>
    <a href="{{ route('dashboard.analytics') }}" class="{{ request()->routeIs('dashboard.analytics') ? 'active' : '' }}">تحلیل‌ها</a>
</div>

<main id="main-content" class="main">
    <header>
        <h1>@yield('header', 'پیشخوان')</h1>
        <form id="logout-form" method="POST" action="{{ route('logout') }}" data-confirm="خروج از حساب؟">
            @csrf
            <button type="submit" class="logout-btn" form="logout-form">خروج</button>
        </form>
    </header>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')

    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="{{ asset('js/confirm.js') }}"></script>
</main>
</body>
</html>