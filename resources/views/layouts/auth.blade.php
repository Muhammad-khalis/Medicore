<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') — MediCore HMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --teal-900: #0d3b38;
            --teal-700: #0f5c57;
            --teal-500: #16a094;
            --teal-400: #1dbfb0;
            --slate-900: #0f1923;
            --slate-500: #5a6a7a;
        }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #f0faf9;
        }
        .auth-panel {
            background: var(--teal-900);
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            padding: 48px;
            position: relative; overflow: hidden;
        }
        .auth-panel::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 30% 70%, rgba(29,191,176,.18) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 20%, rgba(22,160,148,.12) 0%, transparent 50%);
        }
        .auth-panel-content { position: relative; z-index: 1; text-align: center; max-width: 380px; }
        .panel-logo {
            width: 64px; height: 64px;
            background: var(--teal-400); border-radius: 18px;
            display: flex; align-items: center; justify-content: center;
            font-size: 28px; color: white; margin: 0 auto 24px;
        }
        .panel-title { font-family: 'Space Grotesk', sans-serif; font-size: 2rem; font-weight: 700; color: white; line-height: 1.2; margin-bottom: 12px; }
        .panel-sub { font-size: .9rem; color: rgba(255,255,255,.55); line-height: 1.6; }
        .panel-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 40px; }
        .pstat { background: rgba(255,255,255,.07); border-radius: 10px; padding: 14px 10px; }
        .pstat-num { font-family: 'Space Grotesk', sans-serif; font-size: 1.4rem; font-weight: 700; color: var(--teal-400); }
        .pstat-label { font-size: .68rem; color: rgba(255,255,255,.5); margin-top: 2px; }
        .auth-form-area {
            display: flex; flex-direction: column;
            justify-content: center; align-items: center;
            padding: 48px; background: white;
        }
        .auth-form-box { width: 100%; max-width: 400px; }
        .form-head { margin-bottom: 32px; }
        .form-head h2 { font-family: 'Space Grotesk', sans-serif; font-size: 1.5rem; font-weight: 700; color: var(--slate-900); }
        .form-head p  { font-size: .84rem; color: var(--slate-500); margin-top: 6px; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: .8rem; font-weight: 600; color: #374151; margin-bottom: 6px; }
        .input-wrap { position: relative; }
        .input-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: .85rem; }
        .form-control {
            width: 100%; padding: 10px 14px 10px 38px;
            border: 1.5px solid #d1d5db; border-radius: 9px;
            font-size: .875rem; font-family: inherit; color: #111;
            outline: none; transition: border .15s, box-shadow .15s;
        }
        .form-control:focus { border-color: var(--teal-400); box-shadow: 0 0 0 3px rgba(22,160,148,.12); }
        .form-control.is-invalid { border-color: #ef4444; }
        .invalid-feedback { font-size: .74rem; color: #dc2626; margin-top: 4px; }
        .btn-auth {
            width: 100%; padding: 11px;
            background: var(--teal-500); color: white;
            border: none; border-radius: 9px;
            font-size: .9rem; font-weight: 600; cursor: pointer;
            font-family: inherit; transition: background .15s; margin-top: 8px;
        }
        .btn-auth:hover { background: var(--teal-700); }
        .auth-footer { text-align: center; margin-top: 20px; font-size: .82rem; color: var(--slate-500); }
        .auth-footer a { color: var(--teal-500); text-decoration: none; font-weight: 600; }
        .alert { padding: 10px 14px; border-radius: 8px; font-size: .82rem; display: flex; align-items: center; gap: 8px; margin-bottom: 16px; }
        .alert-danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .auth-panel { display: none; }
            .auth-form-area { padding: 32px 24px; }
        }
    </style>
</head>
<body>
    <div class="auth-panel">
        <div class="auth-panel-content">
            <div class="panel-logo"><i class="fa-solid fa-heart-pulse"></i></div>
            <h1 class="panel-title">MediCore Hospital Management</h1>
            <p class="panel-sub">A secure, efficient platform for managing patients, doctors, and appointments with full HCI compliance.</p>
            <div class="panel-stats">
                <div class="pstat"><div class="pstat-num">24/7</div><div class="pstat-label">Uptime</div></div>
                <div class="pstat"><div class="pstat-num">AES</div><div class="pstat-label">Encrypted</div></div>
                <div class="pstat"><div class="pstat-num">HIPAA</div><div class="pstat-label">Compliant</div></div>
            </div>
        </div>
    </div>
    <div class="auth-form-area">
        <div class="auth-form-box">
            @yield('content')
        </div>
    </div>
</body>
</html>