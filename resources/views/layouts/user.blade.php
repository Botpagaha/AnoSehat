<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AnoSehat') — AnoSehat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #0f1117; --surface: #1a1d27; --surface2: #21253a;
            --border: #2a2f45; --accent: #4ade80; --accent-dim: rgba(74,222,128,.15);
            --text: #e8eaf0; --muted: #7b82a0; --danger: #f87171;
            --warn: #fbbf24; --info: #60a5fa; --nav-h: 60px;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; }
        .navbar {
            height: var(--nav-h); background: var(--surface); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; padding: 0 28px; gap: 32px;
            position: sticky; top: 0; z-index: 100;
        }
        .navbar-brand { display: flex; align-items: center; gap: 8px; text-decoration: none; color: var(--text); }
        .brand-logo { width: 30px; height: 30px; background: var(--accent); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; color: #000; }
        .brand-name { font-weight: 700; font-size: 15px; }
        .nav-links { display: flex; gap: 4px; flex: 1; }
        .nav-link { padding: 7px 14px; border-radius: 8px; text-decoration: none; color: var(--muted); font-size: 13.5px; font-weight: 500; transition: all .15s; }
        .nav-link:hover { color: var(--text); background: var(--surface2); }
        .nav-link.active { color: var(--accent); background: var(--accent-dim); }
        .navbar-right { display: flex; align-items: center; gap: 10px; margin-left: auto; }
        .user-chip { display: flex; align-items: center; gap: 8px; padding: 5px 12px; border-radius: 99px; background: var(--surface2); border: 1px solid var(--border); font-size: 13px; }
        .user-avatar { width: 24px; height: 24px; border-radius: 50%; background: var(--accent-dim); border: 1px solid var(--accent); display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; color: var(--accent); }
        .btn-logout { padding: 6px 14px; border-radius: 8px; background: none; border: 1px solid var(--border); color: var(--muted); font-size: 13px; font-weight: 500; cursor: pointer; font-family: inherit; transition: all .15s; }
        .btn-logout:hover { border-color: var(--danger); color: var(--danger); }
        .container { max-width: 900px; margin: 0 auto; padding: 32px 24px; }
        .alert { padding: 12px 16px; border-radius: 8px; font-size: 13.5px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: rgba(74,222,128,.1); border: 1px solid rgba(74,222,128,.25); color: var(--accent); }
        .alert-error   { background: rgba(248,113,113,.1); border: 1px solid rgba(248,113,113,.25); color: var(--danger); }
        .card { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-title { font-size: 15px; font-weight: 600; }
        .card-body  { padding: 20px; }
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 9px 18px; border-radius: 8px; font-size: 13.5px; font-weight: 600; font-family: inherit; cursor: pointer; text-decoration: none; border: none; transition: all .15s; }
        .btn-primary { background: var(--accent); color: #000; }
        .btn-primary:hover { opacity: .85; }
        .btn-secondary { background: var(--surface2); color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { border-color: var(--muted); }
        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        input[type=number], input[type=text], select { width: 100%; padding: 10px 14px; background: var(--surface2); border: 1px solid var(--border); border-radius: 8px; color: var(--text); font-family: inherit; font-size: 14px; transition: border .15s; }
        input:focus, select:focus { outline: none; border-color: var(--accent); }
        .form-error { font-size: 12px; color: var(--danger); margin-top: 4px; }
        .form-hint  { font-size: 11px; color: var(--muted); margin-top: 4px; }
        .form-grid  { display: grid; gap: 16px; }
        .form-grid-2 { grid-template-columns: 1fr 1fr; }
        .form-grid-3 { grid-template-columns: 1fr 1fr 1fr; }
        .badge { display: inline-flex; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 600; }
        .badge-green  { background: rgba(74,222,128,.15); color: #4ade80; }
        .badge-blue   { background: rgba(96,165,250,.15); color: #60a5fa; }
        .badge-yellow { background: rgba(251,191,36,.15); color: #fbbf24; }
        .badge-red    { background: rgba(248,113,113,.15); color: #f87171; }
        .badge-purple { background: rgba(167,139,250,.15); color: #a78bfa; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar">
    <a href="{{ route('user.dashboard') }}" class="navbar-brand">
    <img src="{{ asset('images/anosehat-logo-navbar.svg') }}"
         alt="AnoSehat"
         height="36"
         style="display:block">
    </a>
    <div class="nav-links">
        <a href="{{ route('user.dashboard') }}" class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('user.profil.create') }}" class="nav-link {{ request()->routeIs('user.profil.*') ? 'active' : '' }}">Profil Kesehatan</a>
        <a href="{{ route('user.rekomendasi.index') }}" class="nav-link {{ request()->routeIs('user.rekomendasi.*') ? 'active' : '' }}">Rekomendasi Menu</a>
    </div>
    <div class="navbar-right">
        <div class="user-chip">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            {{ auth()->user()->name }}
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout">Keluar</button>
        </form>
    </div>
</nav>
<div class="container">
    @if(session('success'))
        <div class="alert alert-success">✓ {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">✗ {{ session('error') }}</div>
    @endif
    @yield('content')
</div>
@stack('scripts')
</body>
</html>
