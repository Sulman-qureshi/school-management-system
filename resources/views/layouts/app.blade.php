<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Al-Noor Public School' }}</title>
    <style>
        body { font-family: "Segoe UI", system-ui, sans-serif; background: #eef1f5; color: #17233a; margin: 0; }
        .wrap { display: flex; min-height: 100vh; }
        .side { width: 230px; background: #0e2140; color: #dbe4f2; padding: 22px 14px; }
        .side h1 { font-family: Georgia, serif; font-size: 17px; margin: 0 8px 22px; line-height: 1.35; }
        .side a { display: block; color: #dbe4f2; text-decoration: none; padding: 9px 10px; border-radius: 7px; font-size: 14px; }
        .side a:hover, .side a.on { background: #1d3d6b; color: #fff; box-shadow: inset 3px 0 0 #d4a93c; }
        main { flex: 1; padding: 24px 28px; }
        .card { background: #ffffff; border: 1px solid #d9e0ea; border-radius: 12px; padding: 18px 20px; margin-bottom: 16px; }
        .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 16px; }
        .stat b { font-family: Georgia, serif; font-size: 28px; display: block; margin-top: 4px; }
        .stat span { font-size: 12px; text-transform: uppercase; letter-spacing: .5px; color: #5f6d82; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th { text-align: left; font-size: 11px; text-transform: uppercase; letter-spacing: .7px; color: #5f6d82; padding: 0 10px 9px 0; border-bottom: 1px solid #d9e0ea; }
        td { padding: 10px 10px 10px 0; border-bottom: 1px solid #e7ecf2; }
        .btn { background: #16305c; color: #ffffff; border: 0; padding: 8px 15px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .flash { background: #e1efe8; border: 1px solid #bcd8ca; color: #1f5c42; padding: 11px 15px; border-radius: 9px; margin-bottom: 16px; }
        input, select { padding: 8px 11px; border: 1px solid #d9e0ea; border-radius: 8px; font: inherit; background: #fff; }
    </style>
</head>
<body>
<div class="wrap">
    <aside class="side">
        <h1>Al-Noor Public School</h1>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'on' : '' }}">Dashboard</a>
        <a href="{{ route('students.index') }}" class="{{ request()->routeIs('students.*') ? 'on' : '' }}">Students</a>
        <a href="{{ route('teachers.index') }}" class="{{ request()->routeIs('teachers.*') ? 'on' : '' }}">Teachers</a>
        <a href="{{ route('attendance.index') }}" class="{{ request()->routeIs('attendance.*') ? 'on' : '' }}">Attendance</a>
        <a href="{{ route('fees.index') }}" class="{{ request()->routeIs('fees.*') ? 'on' : '' }}">Fees &amp; Vouchers</a>
    </aside>
    <main>
        @if (session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>
