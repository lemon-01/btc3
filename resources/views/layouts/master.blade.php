<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quan ly khoa hoc')</title>
    <style>
        :root {
            --bg: #f4f7ec;
            --surface: #ffffff;
            --text: #1d2d35;
            --muted: #6c7f88;
            --primary: #12664f;
            --accent: #f7b538;
            --danger: #b42318;
            --border: #dbe5d1;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at 20% 20%, #f9fbf4, var(--bg));
            color: var(--text);
        }

        .app { display: flex; min-height: 100vh; }
        .sidebar {
            width: 240px;
            background: linear-gradient(180deg, #0f4c3a, #12664f);
            color: #fff;
            padding: 24px 18px;
        }
        .brand { font-size: 20px; font-weight: 700; margin-bottom: 24px; }
        .nav-link {
            display: block;
            color: #f2f9f6;
            text-decoration: none;
            margin-bottom: 10px;
            padding: 10px 12px;
            border-radius: 10px;
        }
        .nav-link:hover, .nav-link.active { background: rgba(255, 255, 255, 0.15); }

        .content { flex: 1; padding: 24px; }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 4px 20px rgba(16, 24, 40, 0.04);
        }
        .grid { display: grid; gap: 16px; }
        .grid-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .grid-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        .grid-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }

        .btn {
            border: 0;
            border-radius: 10px;
            padding: 8px 14px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-weight: 600;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-outline { border: 1px solid var(--primary); color: var(--primary); background: #fff; }
        .btn-danger { background: var(--danger); color: #fff; }

        .input, .select, .textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #d0ddd4;
            border-radius: 10px;
            margin-top: 6px;
        }
        .label { font-size: 14px; color: var(--muted); font-weight: 600; }
        .muted { color: var(--muted); }

        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--surface);
        }
        th, td {
            border-bottom: 1px solid #eaf0e4;
            text-align: left;
            padding: 10px;
            vertical-align: middle;
        }
        th { color: var(--muted); font-size: 13px; text-transform: uppercase; }

        .row-actions { display: flex; gap: 8px; flex-wrap: wrap; }
        .thumb { width: 72px; height: 48px; border-radius: 8px; object-fit: cover; }

        @media (max-width: 1024px) {
            .grid-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 768px) {
            .app { flex-direction: column; }
            .sidebar { width: 100%; }
            .grid-4, .grid-3, .grid-2 { grid-template-columns: 1fr; }
            .content { padding: 16px; }
        }
    </style>
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">Quản Lý Khóa Học</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Tổng quan</a>
        <a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">Khóa học</a>
        <a href="{{ route('lessons.overview') }}" class="nav-link {{ request()->routeIs('lessons.overview') || request()->routeIs('courses.lessons.*') || request()->routeIs('lessons.*') ? 'active' : '' }}">Bài học</a>
        <a href="{{ route('enrollments.index') }}" class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}">Đăng ký học</a>
    </aside>

    <main class="content">
        <x-alert />
        @yield('content')
    </main>
</div>
</body>
</html>
