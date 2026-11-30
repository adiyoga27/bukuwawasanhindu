@extends('layouts.guest')

@section('css')
    <title>Daftar Akun | Buku Wawasan Hindu</title>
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
                    <h1>Buat Akun</h1>
                    <p>Gratis. Untuk membeli & membaca buku digital.</p>

                    @if ($errors->any())
                        <div class="au-err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
                    @endif

                    @include('contents.guest.auth._google', ['label' => 'Daftar dengan Google'])

                    <form method="POST" action="{{ route('customer.register') }}" class="au-js-form">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" for="name">Nama lengkap</label>
                            <div class="au-input">
                                <i class="far fa-user"></i>
                                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100" autocomplete="name" autofocus placeholder="Nama Anda">
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label" for="email">Email</label>
                                <div class="au-input">
                                    <i class="far fa-envelope"></i>
                                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="phone">No. WhatsApp <span class="text-muted fw-normal">(opsional)</span></label>
                                <div class="au-input">
                                    <i class="fab fa-whatsapp"></i>
                                    <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone') }}" maxlength="20" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx">
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label class="form-label" for="password">Password</label>
                                <div class="au-input">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" class="form-control" id="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Min. 8, huruf & angka">
                                    <button type="button" class="au-eye" aria-label="Tampilkan password" data-eye="password"><i class="far fa-eye"></i></button>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label" for="password_confirmation">Ulangi password</label>
                                <div class="au-input">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Ketik ulang">
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="au-submit">Daftar Sekarang</button>
                    </form>
                    <div class="au-alt">Sudah punya akun? <a href="{{ route('customer.login') }}">Masuk</a></div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    @include('contents.guest.auth._js')
@endsection
