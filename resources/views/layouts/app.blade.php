<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MediCore HMS')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --teal-900: #0d3b38; --teal-700: #0f5c57; --teal-500: #16a094;
            --teal-400: #1dbfb0; --teal-100: #e0f5f4; --teal-50: #f0faf9;
            --slate-900: #0f1923; --slate-700: #2c3e50; --slate-500: #5a6a7a;
            --slate-300: #b0bec5; --slate-100: #f1f5f7; --white: #ffffff;
            --danger: #e53935; --warning: #fb8c00; --success: #2e7d32;
            --sidebar-w: 260px; --radius: 12px;
            --shadow-sm: 0 1px 4px rgba(0,0,0,.08);
            --shadow-md: 0 4px 16px rgba(0,0,0,.10);
        }
        body { font-family: 'Inter', sans-serif; background: var(--slate-100); color: var(--slate-700); display: flex; min-height: 100vh; }
        .sidebar { width: var(--sidebar-w); background: var(--teal-900); min-height: 100vh; position: fixed; top: 0; left: 0; display: flex; flex-direction: column; z-index: 100; box-shadow: 4px 0 20px rgba(0,0,0,.15); }
        .sidebar-brand { padding: 24px 20px 20px; border-bottom: 1px solid rgba(255,255,255,.08); }
        .sidebar-brand .logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
        .logo-icon { width: 38px; height: 38px; background: var(--teal-400); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; color: white; }
        .logo-text { font-family: 'Space Grotesk', sans-serif; font-size: 1.2rem; font-weight: 700; color: white; }
        .logo-sub { font-size: .65rem; color: var(--teal-400); letter-spacing: .06em; text-transform: uppercase; }
        .sidebar-user { padding: 16px 20px; display: flex; align-items: center; gap: 10px; border-bottom: 1px solid rgba(255,255,255,.08); }
        .user-avatar { width: 36px; height: 36px; background: var(--teal-500); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: .85rem; flex-shrink: 0; }
        .user-name { font-size: .83rem; font-weight: 600; color: white; }
        .user-role { font-size: .7rem; color: var(--teal-400); }
        .sidebar-nav { flex: 1; padding: 12px; overflow-y: auto; }
        .nav-section-label { font-size: .63rem; font-weight: 600; letter-spacing: .09em; text-transform: uppercase; color: var(--slate-300); padding: 14px 8px 6px; opacity: .6; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 8px; text-decoration: none; font-size: .85rem; font-weight: 500; color: rgba(255,255,255,.7); transition: background .15s, color .15s; margin-bottom: 2px; }
        .nav-link i { width: 18px; text-align: center; font-size: .9rem; }
        .nav-link:hover, .nav-link.active { background: rgba(255,255,255,.1); color: white; }
        .nav-link.active { background: var(--teal-700); }
        .nav-badge { margin-left: auto; background: var(--teal-400); color: white; font-size: .65rem; font-weight: 700; padding: 2px 7px; border-radius: 20px; }
        .sidebar-footer { padding: 12px; border-top: 1px solid rgba(255,255,255,.08); }
        .sidebar-footer a { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 8px; font-size: .83rem; color: rgba(255,255,255,.6); text-decoration: none; transition: background .15s; }
        .sidebar-footer a:hover { background: rgba(255,255,255,.08); color: white; }
        .main-wrap { margin-left: var(--sidebar-w); flex: 1; display: flex; flex-direction: column; min-height: 100vh; }
        .topbar { background: white; padding: 0 28px; height: 62px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #e8edf2; position: sticky; top: 0; z-index: 50; box-shadow: var(--shadow-sm); }
        .topbar-title { font-family: 'Space Grotesk', sans-serif; font-size: 1.1rem; font-weight: 600; color: var(--slate-900); }
        .topbar-right { display: flex; align-items: center; gap: 16px; }
        .topbar-btn { width: 36px; height: 36px; border-radius: 8px; border: 1px solid #e2e8f0; background: white; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--slate-500); font-size: .9rem; position: relative; transition: background .15s; }
        .topbar-btn:hover { background: var(--teal-50); color: var(--teal-500); }
        .notif-dot { position: absolute; top: 6px; right: 6px; width: 7px; height: 7px; background: var(--danger); border-radius: 50%; }
        .page-content { padding: 28px; flex: 1; }
        .card { background: white; border-radius: var(--radius); box-shadow: var(--shadow-sm); border: 1px solid #edf2f7; }
        .card-header { padding: 18px 22px; border-bottom: 1px solid #edf2f7; display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-family: 'Space Grotesk', sans-serif; font-size: .95rem; font-weight: 600; color: var(--slate-900); }
        .card-body { padding: 22px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 24px; }
        .stat-card { background: white; border-radius: var(--radius); padding: 20px 22px; display: flex; align-items: center; gap: 16px; box-shadow: var(--shadow-sm); border: 1px solid #edf2f7; transition: transform .2s, box-shadow .2s; }
        .stat-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
        .stat-icon.teal { background: var(--teal-100); color: var(--teal-500); }
        .stat-icon.blue { background: #e3f2fd; color: #1565c0; }
        .stat-icon.orange { background: #fff3e0; color: #e65100; }
        .stat-icon.green { background: #e8f5e9; color: #2e7d32; }
        .stat-num { font-family: 'Space Grotesk', sans-serif; font-size: 1.7rem; font-weight: 700; color: var(--slate-900); line-height: 1; }
        .stat-label { font-size: .78rem; color: var(--slate-500); margin-top: 3px; }
        .stat-delta { font-size: .72rem; margin-top: 4px; }
        .stat-delta.up { color: var(--success); }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: .84rem; }
        thead th { padding: 11px 16px; text-align: left; background: var(--slate-100); color: var(--slate-500); font-weight: 600; font-size: .73rem; letter-spacing: .05em; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; }
        tbody tr { border-bottom: 1px solid #f0f4f8; transition: background .1s; }
        tbody tr:hover { background: var(--teal-50); }
        tbody td { padding: 12px 16px; vertical-align: middle; }
        .badge { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 20px; font-size: .71rem; font-weight: 600; }
        .badge-success { background: #e8f5e9; color: #2e7d32; }
        .badge-warning { background: #fff8e1; color: #e65100; }
        .badge-danger { background: #ffebee; color: #c62828; }
        .badge-info { background: #e3f2fd; color: #1565c0; }
        .badge-teal { background: var(--teal-100); color: var(--teal-700); }
        .btn { display: inline-flex; align-items: center; gap: 7px; padding: 9px 18px; border-radius: 8px; font-size: .83rem; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: all .15s; }
        .btn-primary { background: var(--teal-500); color: white; }
        .btn-primary:hover { background: var(--teal-700); }
        .btn-outline { background: white; color: var(--slate-700); border: 1px solid #d0d8e0; }
        .btn-outline:hover { border-color: var(--teal-400); color: var(--teal-500); }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #c62828; }
        .btn-sm { padding: 6px 12px; font-size: .78rem; }
        .btn-icon { width: 32px; height: 32px; padding: 0; justify-content: center; }
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: .8rem; font-weight: 600; color: var(--slate-700); margin-bottom: 6px; }
        .form-control { width: 100%; padding: 10px 14px; border: 1.5px solid #d0d8e0; border-radius: 8px; font-size: .85rem; font-family: inherit; color: var(--slate-900); background: white; transition: border .15s, box-shadow .15s; outline: none; }
        .form-control:focus { border-color: var(--teal-400); box-shadow: 0 0 0 3px rgba(22,160,148,.12); }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback { font-size: .75rem; color: var(--danger); margin-top: 4px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0 18px; }
        .alert { padding: 12px 16px; border-radius: 8px; display: flex; align-items: flex-start; gap: 10px; font-size: .84rem; margin-bottom: 20px; }
        .alert-success { background: #e8f5e9; color: #2e7d32; border-left: 4px solid #4caf50; }
        .alert-danger { background: #ffebee; color: #c62828; border-left: 4px solid #f44336; }
        .avatar { width: 32px; height: 32px; border-radius: 50%; background: var(--teal-100); color: var(--teal-700); display: inline-flex; align-items: center; justify-content: center; font-size: .75rem; font-weight: 700; flex-shrink: 0; }
        .page-header { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 24px; }
        .page-header h1 { font-family: 'Space Grotesk', sans-serif; font-size: 1.5rem; font-weight: 700; color: var(--slate-900); }
        .page-header p { font-size: .83rem; color: var(--slate-500); margin-top: 2px; }
    </style>
    @stack('styles')
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="logo">
            <div class="logo-icon"><i class="fa-solid fa-heart-pulse"></i></div>
            <div>
                <div class="logo-text">MediCore</div>
                <div class="logo-sub">HMS v1.0</div>
            </div>
        </a>
    </div>
    @auth
    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
        <div>
            <div class="user-name">{{ auth()->user()->name }}</div>
            <div class="user-role">{{ ucfirst(auth()->user()->role ?? 'Admin') }}</div>
        </div>
    </div>
    @endauth
    <nav class="sidebar-nav">
        <div class="nav-section-label">Main</div>
        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="fa-solid fa-chart-pie"></i> Dashboard
        </a>

        <div class="nav-section-label">Clinical</div>
        <a href="{{ route('patients.index') }}" class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
            <i class="fa-solid fa-hospital-user"></i> Patients
        </a>
        <a href="{{ route('doctors.index') }}" class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
            <i class="fa-solid fa-user-doctor"></i> Doctors
        </a>
        <a href="{{ route('appointments.index') }}" class="nav-link {{ request()->routeIs('appointments.*') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i> Appointments
            @php $pending = \App\Models\Appointment::where('status','pending')->count(); @endphp
            @if($pending > 0)<span class="nav-badge">{{ $pending }}</span>@endif
        </a>
        <a href="{{ route('medical-records.index') }}" class="nav-link {{ request()->routeIs('medical-records.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-medical"></i> Medical Records
        </a>
        <a href="{{ route('bills.index') }}" class="nav-link {{ request()->routeIs('bills.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-invoice-dollar"></i> Billing
        </a>

        <div class="nav-section-label">System</div>
        <a href="#" class="nav-link"><i class="fa-solid fa-gear"></i> Settings</a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a href="#" onclick="this.closest('form').submit()" style="display:flex;align-items:center;gap:10px;padding:9px 12px;border-radius:8px;font-size:.83rem;color:rgba(255,255,255,.6);text-decoration:none;">
                <i class="fa-solid fa-right-from-bracket"></i> Sign Out
            </a>
        </form>
    </div>
</aside>
<div class="main-wrap">
    <header class="topbar">
        <div class="topbar-title">@yield('topbar-title', 'Dashboard')</div>
        <div class="topbar-right">
            <button class="topbar-btn"><i class="fa-regular fa-bell"></i><span class="notif-dot"></span></button>
            <button class="topbar-btn"><i class="fa-regular fa-circle-question"></i></button>
        </div>
    </header>
    <main class="page-content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="fa-solid fa-circle-exclamation"></i> {{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>
<script>
setTimeout(() => {
    document.querySelectorAll('.alert').forEach(a => {
        a.style.transition = 'opacity .4s';
        a.style.opacity = '0';
        setTimeout(() => a.remove(), 400);
    });
}, 4000);
</script>
@stack('scripts')
</body>
</html>