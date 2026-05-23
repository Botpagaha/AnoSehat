<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — AnoSehat</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --border: #2a2f45;
            --accent: #4ade80;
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

        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 48px 48px;
            opacity: .3;
            pointer-events: none;
        }

        .card {
            width: 100%; max-width: 440px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 40px 36px;
            position: relative; z-index: 1;
        }
        .card::before {
            content: '';
            position: absolute; top: -1px; left: 50%;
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
            width: 36px; height: 36px; background: var(--accent);
            border-radius: 10px; display: flex; align-items: center;
            justify-content: center; font-weight: 800; font-size: 16px; color: #000;
        }
        .brand-name { font-size: 18px; font-weight: 700; }
        .brand-sub  { font-size: 11px; color: var(--muted); }

        h1 { font-size: 22px; font-weight: 700; margin-bottom: 6px; }
        .subtitle { font-size: 13px; color: var(--muted); margin-bottom: 28px; }

        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        input[type=text], input[type=email], input[type=password] {
            width: 100%; padding: 11px 14px;
            background: #0f1117; border: 1px solid var(--border);
            border-radius: 8px; color: var(--text);
            font-family: inherit; font-size: 14px; transition: border .15s;
        }
        input:focus { outline: none; border-color: var(--accent); }

        .form-error { font-size: 12px; color: var(--danger); margin-top: 5px; }
        .form-hint  { font-size: 11px; color: var(--muted); margin-top: 4px; }

        .btn-submit {
            width: 100%; padding: 12px;
            background: var(--accent); color: #000;
            border: none; border-radius: 8px;
            font-family: inherit; font-size: 14px; font-weight: 700;
            cursor: pointer; transition: opacity .15s; margin-top: 6px;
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

        .link-login {
            display: block; text-align: center;
            font-size: 13px; color: var(--muted); text-decoration: none;
        }
        .link-login span { color: var(--accent); font-weight: 600; }
        .link-login:hover span { text-decoration: underline; }

        .password-strength {
            display: flex; gap: 4px; margin-top: 6px;
        }
        .strength-bar {
            flex: 1; height: 3px; border-radius: 2px;
            background: var(--border); transition: background .2s;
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

    <h1>Buat Akun Baru</h1>
    <p class="subtitle">Daftar gratis dan mulai hidup sehat hari ini</p>

    <form action="{{ route('register.post') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name') }}"
                   placeholder="cth: Budi Santoso" required autofocus>
            @error('name') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email') }}"
                   placeholder="nama@email.com" required>
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Minimal 6 karakter" required
                   oninput="cekKekuatan(this.value)">
            <div class="password-strength">
                <div class="strength-bar" id="bar1"></div>
                <div class="strength-bar" id="bar2"></div>
                <div class="strength-bar" id="bar3"></div>
                <div class="strength-bar" id="bar4"></div>
            </div>
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Ulangi password" required>
        </div>

        <button type="submit" class="btn-submit">Daftar Sekarang</button>
    </form>

    <div class="divider">sudah punya akun?</div>

    <a href="{{ route('login') }}" class="link-login">
        <span>Masuk di sini</span>
    </a>
</div>

<script>
function cekKekuatan(val) {
    const bars = [bar1, bar2, bar3, bar4];
    bars.forEach(b => b.style.background = 'var(--border)');

    let skor = 0;
    if (val.length >= 6)  skor++;
    if (val.length >= 10) skor++;
    if (/[A-Z]/.test(val) || /[0-9]/.test(val)) skor++;
    if (/[^A-Za-z0-9]/.test(val)) skor++;

    const warna = ['#f87171','#fbbf24','#60a5fa','#4ade80'];
    for (let i = 0; i < skor; i++) {
        bars[i].style.background = warna[skor - 1];
    }
}
</script>
</body>
</html>
