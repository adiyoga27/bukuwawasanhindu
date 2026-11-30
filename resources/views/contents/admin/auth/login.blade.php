<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>Masuk · Admin Buku Wawasan Hindu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link rel="shortcut icon" href="{{ url('assets/images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('assets/admin/admin.css') }}?v={{ filemtime(public_path('assets/admin/admin.css')) }}" rel="stylesheet" type="text/css" />
    <style>
        body { min-height: 100vh; display: flex; }
        .lg-side { flex: 1; position: relative; color: #fff; padding: 3rem; display: flex; flex-direction: column; justify-content: space-between; background: radial-gradient(circle at 85% 15%, rgba(255, 209, 102, .25), transparent 40%), linear-gradient(135deg, #0d1847, #121f5a 45%, #2b3fa8); overflow: hidden; }
        .lg-side::before { content: ''; position: absolute; inset: 0; background-image: radial-gradient(rgba(255, 255, 255, .08) 1px, transparent 1px); background-size: 22px 22px; }
        .lg-side > * { position: relative; }
        .lg-side h2 { color: #fff; font-size: 2.2rem; font-weight: 800; line-height: 1.2; max-width: 460px; }
        .lg-side p { color: rgba(255, 255, 255, .75); max-width: 420px; }
        .lg-form { width: 100%; max-width: 520px; display: flex; align-items: center; justify-content: center; padding: 2rem; background: #fff; }
        .lg-box { width: 100%; max-width: 380px; }
        .lg-box h1 { font-size: 1.6rem; margin-bottom: .35rem; }
        .lg-eye { border: 1px solid #dde2ec; border-left: none; background: #fff; border-radius: 0 10px 10px 0; padding: 0 .9rem; color: #6b7280; }
        @media (max-width: 991.98px) { .lg-side { display: none; } .lg-form { max-width: none; } }
    </style>
</head>
<body>
    <div class="lg-side">
        <div class="d-flex align-items-center gap-2">
            <span class="adm-brand-logo" style="background:rgba(255,255,255,.15)"><i class="bx bx-book-open"></i></span>
            <b>Buku Wawasan Hindu</b>
        </div>
        <div>
            <h2>Kelola toko buku Anda dengan mudah.</h2>
            <p>Tambah buku, atur stok, tulis artikel, dan pantau pengunjung — semua dari satu tempat.</p>
        </div>
        <small style="color:rgba(255,255,255,.5)">&copy; {{ date('Y') }} Buku Wawasan Hindu</small>
    </div>

    <div class="lg-form">
        <div class="lg-box">
            <span class="adm-brand-logo mb-4 d-lg-none"><i class="bx bx-book-open"></i></span>
            <h1>Masuk ke Panel Admin</h1>
            <p class="text-muted mb-4">Gunakan email dan password admin Anda.</p>

            @if ($errors->any() || session('error'))
                <div class="alert alert-danger d-flex gap-2 align-items-start" style="border-radius:12px">
                    <i class="bx bx-error-circle fs-5"></i><div>{{ $errors->first() ?: session('error') }}</div>
                </div>
            @endif

            <form action="{{ url('login') }}" method="POST" id="loginForm">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                        <input type="email" name="email" class="form-control" id="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus autocomplete="username">
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bx bx-lock-alt"></i></span>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Password" required autocomplete="current-password" style="border-right:none">
                        <button class="lg-eye" type="button" id="togglePass" aria-label="Tampilkan password"><i class="bx bx-show"></i></button>
                    </div>
                </div>
                <button class="btn btn-primary btn-lg w-100" type="submit" id="loginBtn">Masuk <i class="bx bx-right-arrow-alt"></i></button>
            </form>
            <div class="text-center mt-4">
                <a href="{{ url('/') }}" class="small text-muted text-decoration-none"><i class="bx bx-arrow-back"></i> Kembali ke website</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('togglePass').addEventListener('click', function () {
            var input = document.getElementById('password');
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            this.innerHTML = show ? '<i class="bx bx-hide"></i>' : '<i class="bx bx-show"></i>';
        });
        document.getElementById('loginForm').addEventListener('submit', function () {
            var b = document.getElementById('loginBtn');
            b.disabled = true;
            b.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Memproses...';
        });
    </script>
</body>
</html>
