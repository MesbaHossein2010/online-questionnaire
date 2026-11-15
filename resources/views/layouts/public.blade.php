<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'فرم')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f1117;
            --card-bg: #1a1d23;
            --text: #e8eaed;
            --text-muted: #9aa0a6;
            --accent: #5e81ac;
            --accent-hover: #4c6d99;
            --accent-light: rgba(94, 129, 172, 0.15);
            --secondary: #bf616a;
            --secondary-hover: #a5515a;
            --danger: #d63384;
            --danger-hover: #b02a6f;
            --success: #34a853;
            --warning: #fbbc05;
            --border: #2d3239;
            --input-bg: #14171c;
            --input-border: #3c4249;
            --overlay: rgba(15, 17, 23, 0.95);
            --progress-bg: #2d3239;
            --progress-fill: #5e81ac;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.3);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.4);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.5);
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
            --transition-fast: 120ms ease-out;
            --transition-base: 200ms cubic-bezier(0.4,0,0.2,1);
            --transition-slow: 300ms cubic-bezier(0.4,0,0.2,1);
            --max-width: 680px;
        }

        [data-theme="light"] {
            --bg: #f7f7f8;
            --card-bg: #ffffff;
            --text: #1e1e1e;
            --text-muted: #5f6368;
            --accent: #3b5998;
            --accent-hover: #2d4578;
            --accent-light: rgba(59, 89, 152, 0.12);
            --secondary: #d63384;
            --secondary-hover: #b02a6f;
            --danger: #d63384;
            --danger-hover: #b02a6f;
            --success: #1e8e3e;
            --warning: #f9ab00;
            --border: #dadce0;
            --input-bg: #ffffff;
            --input-border: #dadce0;
            --overlay: rgba(247, 247, 248, 0.95);
            --progress-bg: #e8eaed;
            --progress-fill: #3b5998;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.08);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.1);
            --shadow-lg: 0 10px 40px rgba(0,0,0,0.12);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Vazirmatn", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        html { scroll-behavior: smooth; }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.7;
            transition: background-color var(--transition-base), color var(--transition-base);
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
            transition: top var(--transition-fast);
            border-radius: 0 0 0 var(--radius-sm);
        }
        .skip-link:focus { top: 0; }

        /* Theme toggle button */
        .theme-toggle {
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 50;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            width: 44px;
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text);
            box-shadow: var(--shadow-md);
            transition: transform var(--transition-fast), box-shadow var(--transition-fast), background-color var(--transition-base);
        }
        .theme-toggle:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-lg);
        }
        .theme-toggle:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }
        .theme-toggle svg { width: 22px; height: 22px; }
        .theme-toggle .sun-icon { display: none; }
        [data-theme="light"] .theme-toggle .sun-icon { display: block; }
        [data-theme="light"] .theme-toggle .moon-icon { display: none; }

        /* Main content wrapper */
        .public-main {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem 1rem;
        }

        /* Progress bar at top of viewport */
        .progress-bar-container {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--progress-bg);
            z-index: 40;
            transform-origin: left center;
        }
        .progress-bar {
            height: 100%;
            background: var(--progress-fill);
            border-radius: 0 4px 4px 0;
            transition: width var(--transition-base);
            transform-origin: left center;
        }
        .progress-text {
            position: absolute;
            top: -1.8rem;
            left: 0;
            font-size: 0.7rem;
            color: var(--text-muted);
            white-space: nowrap;
            opacity: 0;
            transition: opacity var(--transition-fast);
        }
        .progress-bar-container:hover .progress-text,
        .progress-bar-container:focus-within .progress-text {
            opacity: 1;
        }

        /* Card styles */
        .public-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 2rem;
            width: 100%;
            max-width: var(--max-width);
            box-shadow: var(--shadow-md);
            transition: background-color var(--transition-base), border-color var(--transition-base), box-shadow var(--transition-base);
            animation: card-enter var(--transition-slow) ease-out;
        }

        @keyframes card-enter {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            .public-card { animation: none; opacity: 1; transform: none; }
        }

        /* Form title & description */
        .form-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .form-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        .form-description {
            color: var(--text-muted);
            line-height: 1.8;
            margin-bottom: 1rem;
        }
        .form-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
            align-items: center;
            color: var(--text-muted);
            font-size: 0.875rem;
        }
        .meta-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            background: var(--accent-light);
            color: var(--accent);
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        /* Question slide container */
        .question-slide {
            display: none;
            animation: slide-in var(--transition-slow) ease-out;
        }
        .question-slide.active {
            display: block;
        }

        @keyframes slide-in {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        [dir="rtl"] @keyframes slide-in {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @media (prefers-reduced-motion: reduce) {
            .question-slide { animation: none; opacity: 1; transform: none; }
        }

        /* Question card */
        .question-card {
            margin-bottom: 1.5rem;
        }
        .question-label {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }
        .question-number {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--accent);
            background: var(--accent-light);
            padding: 0.2rem 0.6rem;
            border-radius: var(--radius-sm);
            flex-shrink: 0;
            margin-top: 0.15rem;
        }
        .question-text {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text);
            line-height: 1.5;
            flex: 1;
            min-width: 0;
        }
        .required-indicator {
            color: var(--danger);
            font-size: 0.875rem;
            margin-top: 0.15rem;
            flex-shrink: 0;
        }

        /* Form inputs - unified styling */
        .form-field { margin-bottom: 0; }
        .form-field label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text); }
        .form-field input[type="text"],
        .form-field input[type="email"],
        .form-field input[type="number"],
        .form-field input[type="date"],
        .form-field input[type="time"],
        .form-field input[type="password"],
        .form-field textarea,
        .form-field select {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid var(--input-border);
            border-radius: var(--radius-md);
            background: var(--input-bg);
            color: var(--text);
            font-size: 1rem;
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast), background-color var(--transition-base);
        }
        .form-field input:focus,
        .form-field textarea:focus,
        .form-field select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-light);
        }
        .form-field input::placeholder,
        .form-field textarea::placeholder {
            color: var(--text-muted);
        }
        .form-field select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='20' height='20' viewBox='0 0 24 24' fill='none' stroke='%239aa0a6' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: left 1rem center;
            padding-left: 2.5rem;
        }
        [dir="rtl"] .form-field select {
            background-position: right 1rem center;
            padding-left: 1rem;
            padding-right: 2.5rem;
        }

        /* Radio & Checkbox */
        .option-group { display: flex; flex-direction: column; gap: 0.5rem; }
        .option-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: border-color var(--transition-fast), background-color var(--transition-fast), box-shadow var(--transition-fast);
        }
        .option-label:hover {
            border-color: var(--accent);
            background: var(--accent-light);
        }
        .option-label:has(input:focus-visible) {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }
        .option-label input[type="radio"],
        .option-label input[type="checkbox"] {
            width: 20px;
            height: 20px;
            accent-color: var(--accent);
            flex-shrink: 0;
            cursor: pointer;
        }
        .option-label span { flex: 1; color: var(--text); font-size: 0.95rem; }

        /* Star rating */
        .star-rating {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
            direction: ltr;
        }
        .star-rating label {
            cursor: pointer;
            display: flex;
            align-items: center;
        }
        .star-rating input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .star-rating svg {
            width: 44px;
            height: 44px;
            fill: var(--text-muted);
            stroke: var(--text-muted);
            stroke-width: 1.5;
            transition: fill var(--transition-fast), transform var(--transition-fast), stroke var(--transition-fast);
        }
        .star-rating label:hover svg,
        .star-rating input:checked ~ svg {
            fill: var(--warning);
            stroke: var(--warning);
            transform: scale(1.15);
        }
        .star-rating input:focus-visible + svg {
            outline: 2px solid var(--accent);
            outline-offset: 3px;
            border-radius: 4px;
        }

        /* Priority rearrange */
        .rearrange-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        .rearrange-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: var(--radius-md);
            cursor: grab;
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast), transform var(--transition-fast);
        }
        .rearrange-item.dragging {
            opacity: 0.5;
            transform: scale(1.02);
            box-shadow: var(--shadow-lg);
            z-index: 10;
        }
        .rearrange-item:active { cursor: grabbing; }
        .drag-handle {
            color: var(--text-muted);
            font-size: 1.25rem;
            cursor: grab;
            flex-shrink: 0;
            padding: 0.25rem;
        }
        .rearrange-rank {
            min-width: 2rem;
            text-align: center;
            color: var(--accent);
            font-weight: 700;
            font-size: 1rem;
        }
        .rearrange-text { flex: 1; color: var(--text); }

        /* Error messages */
        .field-error {
            color: var(--danger);
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }
        .field-error::before {
            content: "";
            width: 6px;
            height: 6px;
            background: var(--danger);
            border-radius: 50%;
            flex-shrink: 0;
        }

        /* Navigation buttons */
        .form-navigation {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border);
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.875rem 1.75rem;
            border-radius: var(--radius-md);
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: transform var(--transition-fast), background-color var(--transition-fast), box-shadow var(--transition-fast);
            min-height: 48px;
            min-width: 48px;
        }
        .btn:focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
        .btn:active { transform: scale(0.98); }
        .btn-primary {
            background: var(--accent);
            color: #fff;
            box-shadow: var(--shadow-sm);
        }
        .btn-primary:hover {
            background: var(--accent-hover);
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }
        .btn-secondary {
            background: var(--card-bg);
            color: var(--text);
            border: 1px solid var(--border);
        }
        .btn-secondary:hover {
            background: var(--input-bg);
            border-color: var(--accent);
            transform: translateY(-1px);
        }
        .btn-danger {
            background: var(--danger);
            color: #fff;
        }
        .btn-danger:hover { background: var(--danger-hover); }
        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Thank you page */
        .thankyou-icon {
            width: 96px;
            height: 96px;
            margin: 0 auto 1.5rem;
            animation: checkmark-draw 0.6s ease-out forwards;
        }
        .thankyou-icon circle {
            stroke-dasharray: 301.6;
            stroke-dashoffset: 301.6;
            animation: circle-draw 0.4s ease-out forwards;
        }
        .thankyou-icon path {
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: path-draw 0.3s ease-out 0.3s forwards;
        }
        @keyframes circle-draw { to { stroke-dashoffset: 0; } }
        @keyframes path-draw { to { stroke-dashoffset: 0; } }
        @keyframes checkmark-draw {
            0% { transform: scale(0.5); opacity: 0; }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        @media (prefers-reduced-motion: reduce) {
            .thankyou-icon, .thankyou-icon circle, .thankyou-icon path { animation: none; stroke-dashoffset: 0; transform: scale(1); opacity: 1; }
        }
        .thankyou-title { font-size: 1.75rem; font-weight: 700; color: var(--success); margin-bottom: 0.75rem; }
        .thankyou-text { color: var(--text-muted); line-height: 1.8; margin-bottom: 2rem; }
        .thankyou-actions { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }

        /* Intro page */
        .intro-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: var(--radius-md);
            padding: 1.25rem 1.5rem;
            min-width: 140px;
            text-align: center;
            transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
        }
        .stat-card:hover { border-color: var(--accent); box-shadow: var(--shadow-md); }
        .stat-label { color: var(--text-muted); font-size: 0.8rem; margin-bottom: 0.35rem; }
        .stat-value { font-size: 2rem; font-weight: 700; color: var(--accent); line-height: 1.2; }

        /* Footer note */
        .footer-note {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.8rem;
            margin-top: 2rem;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .public-card { padding: 1.5rem; border-radius: var(--radius-md); }
            .form-title { font-size: 1.5rem; }
            .question-text { font-size: 1rem; }
            .btn { padding: 0.75rem 1.25rem; font-size: 0.95rem; }
            .stat-card { min-width: 120px; padding: 1rem; }
            .stat-value { font-size: 1.5rem; }
            .theme-toggle { top: 0.5rem; left: 0.5rem; width: 40px; height: 40px; }
        }

        @media (max-width: 375px) {
            .form-navigation { flex-direction: column-reverse; }
            .form-navigation .btn { width: 100%; }
        }
    </style>
    @stack('styles')
</head>
<body>
<a href="#main-content" class="skip-link">پرش به محتوای اصلی</a>

<!-- Theme toggle -->
<button class="theme-toggle" aria-label="تغییر تم" data-theme-toggle>
    <svg class="moon-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
    </svg>
    <svg class="sun-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="5"></circle>
        <line x1="12" y1="1" x2="12" y2="3"></line>
        <line x1="12" y1="21" x2="12" y2="23"></line>
        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
        <line x1="1" y1="12" x2="3" y2="12"></line>
        <line x1="21" y1="12" x2="23" y2="12"></line>
        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
    </svg>
</button>

<!-- Progress bar (only on fill page) -->
@if(isset($showProgress) && $showProgress)
<div class="progress-bar-container" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" aria-label="پیشرفت پر کردن فرم">
    <div class="progress-bar" style="width: 0%"></div>
    <span class="progress-text" id="progress-text">سوال ۱ از ۱</span>
</div>
@endif

<main id="main-content" class="public-main" role="main">
    <div class="public-card">
        @yield('content')
    </div>

    <p class="footer-note">
        با ارسال این فرم، شما با قوانین و مقررات موافقت می‌کنید.
    </p>
</main>

<script src="{{ asset('js/theme.js') }}"></script>
@stack('scripts')
</body>
</html>