<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — AnoSehat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --border: #2a2f45;
            --accent: #4ade80;
            --accent-dim: rgba(74,222,128,.12);
            --text: #e8eaf0;
            --muted: #7b82a0;
            --danger: #f87171;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        /* Grid dekoratif background */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 48px 48px;
            opacity: .3;
            pointer-events: none;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 40px 36px;
            position: relative;
            z-index: 1;
        }

        /* Glow accent di atas card */
        .card::before {
            content: '';
            position: absolute;
            top: -1px; left: 50%;
            transform: translateX(-50%);
            width: 120px; height: 2px;
            background: var(--accent);
            border-radius: 0 0 4px 4px;
        }

        .brand {
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 32px;
        }
        .brand-logo {
            width: 36px; height: 36px;
            background: var(--accent);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 16px; color: #000;
        }
        .brand-name { font-size: 18px; font-weight: 700; }
        .brand-sub  { font-size: 11px; color: var(--muted); }

        h1 { font-size: 22px; font-weight: 700; margin-bottom: 6px; }
        .subtitle { font-size: 13px; color: var(--muted); margin-bottom: 28px; }

        .form-group { margin-bottom: 16px; }
        label {
            display: block; font-size: 13px; font-weight: 600;
            margin-bottom: 6px;
        }
        input[type=email], input[type=password], input[type=text] {
            width: 100%; padding: 11px 14px;
            background: #0f1117; border: 1px solid var(--border);
            border-radius: 8px; color: var(--text);
            font-family: inherit; font-size: 14px;
            transition: border .15s;
        }
        input:focus { outline: none; border-color: var(--accent); }

        .form-error {
            font-size: 12px; color: var(--danger); margin-top: 5px;
        }

        .row {
            display: flex; align-items: center;
            justify-content: space-between; margin-bottom: 22px;
            font-size: 13px;
        }
        .remember { display: flex; align-items: center; gap: 7px; color: var(--muted); }
        .remember input[type=checkbox] { accent-color: var(--accent); width: 14px; height: 14px; }

        .btn-submit {
            width: 100%; padding: 12px;
            background: var(--accent); color: #000;
            border: none; border-radius: 8px;
            font-family: inherit; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: opacity .15s;
        }
        .btn-submit:hover { opacity: .85; }

        .divider {
            text-align: center; font-size: 12px; color: var(--muted);
            margin: 20px 0; position: relative;
        }
        .divider::before, .divider::after {
            content: ''; position: absolute; top: 50%;
            width: 42%; height: 1px; background: var(--border);
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }

        .link-register {
            display: block; text-align: center;
            font-size: 13px; color: var(--muted); text-decoration: none;
        }
        .link-register span { color: var(--accent); font-weight: 600; }
        .link-register:hover span { text-decoration: underline; }

        .alert-error {
            padding: 11px 14px; border-radius: 8px; margin-bottom: 18px;
            background: rgba(248,113,113,.1); border: 1px solid rgba(248,113,113,.3);
            color: var(--danger); font-size: 13px;
        }
        .alert-success {
            padding: 11px 14px; border-radius: 8px; margin-bottom: 18px;
            background: rgba(74,222,128,.1); border: 1px solid rgba(74,222,128,.3);
            color: var(--accent); font-size: 13px;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="brand">
        <div class="brand-logo">A</div>
        <div>
            <div class="brand-name">AnoSehat</div>
            <div class="brand-sub">Sistem Rekomendasi Menu Sehat</div>
        </div>
    </div>

    <h1>Selamat Datang</h1>
    <p class="subtitle">Masuk ke akun Anda untuk melanjutkan</p>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->has('email'))
        <div class="alert-error">{{ $errors->first('email') }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com" required autofocus>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="••••••••" required>
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <label class="remember">
                <input type="checkbox" name="remember">
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn-submit">Masuk</button>
    </form>

    <div class="divider">atau</div>

    <a href="{{ route('register') }}" class="link-register">
        Belum punya akun? <span>Daftar sekarang</span>
    </a>
</div>
</body>
</html>
