<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — SEKOLAH UTSMAN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="login-body">
    <div class="login-layout">
        <div class="login-brand-panel">
            <div class="login-brand">
                <div class="school-brand-mark school-brand-mark-large">U</div>
                <div><strong>SEKOLAH UTSMAN</strong><span>SDIT Utsman Bin Affan Surabaya</span></div>
            </div>
            <div class="login-intro">
                <span class="eyebrow">Sistem Informasi Kesiswaan</span>
                <h1>Selamat Datang<br>di Sekolah Utsman</h1>
                <p>Pengelolaan data siswa, kedisiplinan, perilaku, dan prestasi dalam satu sistem terpadu.</p>
            </div>
            <div class="login-panel-footer">SDIT Utsman Bin Affan Surabaya</div>
        </div>
        <div class="login-form-panel">
            <form class="login-card" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="login-card-logo">
                    <div class="school-brand-mark">U</div>
                    <div><strong>SEKOLAH UTSMAN</strong><small>Portal Kesiswaan</small></div>
                </div>
                <h2>Masuk ke Akun</h2>
                <p class="muted">Masukkan username dan kata sandi untuk melanjutkan.</p>
                @if($errors->any())
                    <div class="alert alert-error">{{ $errors->first() }}</div>
                @endif
                <label class="form-label" for="username">Username</label>
                <input class="form-control" id="username" name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
                <label class="form-label" for="password">Kata Sandi</label>
                <div class="password-field">
                    <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                    <button type="button" class="password-toggle" onclick="const p=document.getElementById('password');p.type=p.type==='password'?'text':'password'">Lihat</button>
                </div>
                <label class="checkbox-row"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                <button class="btn btn-primary btn-block" type="submit">Masuk</button>
                <div class="login-footnote">Akun siswa/orang tua menggunakan NISN sebagai username dan kata sandi awal.</div>
            </form>
        </div>
    </div>
</body>
</html>
