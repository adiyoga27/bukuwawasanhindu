@extends('layouts.guest')

@section('css')
    <title>Masuk Akun | Buku Wawasan Hindu</title>
    <meta name="robots" content="noindex, follow">
    <link rel="icon" href="{{ url('assets/images/favicon.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ url('assets/css/store.css') }}?v={{ filemtime(public_path('assets/css/store.css')) }}">
@endsection

@section('content')
    @include('partials.store-flash')
    <section class="au">
        <div class="container">
            <div class="au-card">
                @include('contents.guest.auth._side')
                <div class="au-form">
                    <h1>Masuk</h1>
                    <p>Masuk ke akun Anda untuk membaca koleksi buku digital.</p>
                    @auth('web')
                        <div class="au-note"><i class="fas fa-user-shield"></i> Anda sedang masuk sebagai admin. <a href="{{ url('admin') }}">Buka panel admin</a></div>
                    @endauth

                    @if ($errors->any())
                        <div class="au-err"><i class="fas fa-exclamation-circle me-1"></i> {{ $errors->first() }}</div>
                    @endif

                    @include('contents.guest.auth._google', ['label' => 'Masuk dengan Google'])

                    <form method="POST" action="{{ route('customer.login') }}" class="au-js-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="email">Email</label>
                            <div class="au-input">
                                <i class="far fa-envelope"></i>
                                <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Password</label>
                            <div class="au-input">
                                <i class="fas fa-lock"></i>
                                <input type="password" class="form-control" id="password" name="password" required autocomplete="current-password" placeholder="Password Anda">
                                <button type="button" class="au-eye" aria-label="Tampilkan password" data-eye="password"><i class="far fa-eye"></i></button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-4 small">
                            <label class="form-check-label d-flex align-items-center gap-2"><input type="checkbox" class="form-check-input m-0" name="remember" value="1" checked> Ingat saya</label>
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', $configs?->phone ?? '') }}?text={{ rawurlencode('Halo admin, saya lupa password akun buku digital saya.') }}" target="_blank" rel="noopener" class="text-decoration-none">Lupa password?</a>
                        </div>
                        <button type="submit" class="au-submit">Masuk</button>
                    </form>
                    <div class="au-alt">Belum punya akun? <a href="{{ route('customer.register') }}">Daftar gratis</a></div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    @include('contents.guest.auth._js')
@endsection
