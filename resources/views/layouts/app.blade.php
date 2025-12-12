<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'FMU Dashboard')</title>
    <style>
        :root {
            --bg: #121212;
            --sidebar-bg: #1a1a1a;
            --text: #e0e0e0;
            --accent: #4caf50;
            --hover: #333;
            --button-hover: #388e3c;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background-color: var(--sidebar-bg);
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .sidebar a {
            color: var(--text);
            text-decoration: none;
            padding: 0.6rem 1rem;
            border-radius: 6px;
            transition: background 0.3s;
        }

        .sidebar a:hover {
            background-color: var(--hover);
        }

        .sidebar .logo {
            font-size: 1.4rem;
            font-weight: bold;
            color: var(--accent);
            margin-bottom: 2rem;
            text-align: center;
        }

        .main {
            flex: 1;
            padding: 2rem;
            margin-left: 220px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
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
        }

        header .logout-btn:hover {
            background-color: var(--button-hover);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--sidebar-bg);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 0.8rem 1rem;
            text-align: left;
        }

        th {
            background-color: var(--hover);
        }

        tr:nth-child(even) {
            background-color: #1f1f1f;
        }

        tr:hover {
            background-color: #2a2a2a;
        }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="logo">FMU</div>
    <a href="{{ route('dashboard.index') }}">Dashboard</a>
    <a href="{{ route('dashboard.forms.create') }}">Creat a new form</a>
</div>

<div class="main">
    <header>
        <h1>@yield('header', 'Dashboard')</h1>
        <form method="POST" action="{{ route('auth.logout') }}">
            @csrf
            <button type="submit" class="logout-btn">Logout</button>
        </form>
    </header>

    @yield('content')
</div>
</body>
</html>
