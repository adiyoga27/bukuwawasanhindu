@extends('layouts.account')
@section('title', 'Akun Saya')
@section('content')
    <div class="u-head">
        <h1>Akun Saya</h1>
        <p>Data diri dan password Anda.</p>
    </div>

    <div class="row g-3 g-lg-4">
        <div class="col-lg-6">
            <div class="u-card u-card-pad h-100">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle overflow-hidden flex-shrink-0" style="width:68px;height:68px;font-size:1.6rem;font-weight:800;background:#fde68a;color:#111">
                        @if ($customer->avatar)<img src="{{ $customer->avatar }}" alt="" referrerpolicy="no-referrer" style="width:100%;height:100%;object-fit:cover">@else{{ $customer->initial }}@endif
                    </span>
                    <div>
                        <b class="d-block" style="font-size:1.15rem">{{ $customer->name }}</b>
                        <span class="text-muted">Bergabung {{ $customer->created_at->translatedFormat('F Y') }}</span>
                    </div>
                </div>
                <h2 class="u-card-title">Data diri</h2>
                <form action="{{ route('account.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama lengkap</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $customer->name) }}" required minlength="2" maxlength="100" autocomplete="name">
                        @error('name')<div class="u-err">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $customer->email) }}" required autocomplete="email" inputmode="email">
                        <div class="form-hint">Email dipakai untuk masuk ke akun.</div>
                        @error('email')<div class="u-err">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="phone">Nomor WhatsApp</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" maxlength="20" inputmode="tel" placeholder="Contoh: 081234567890">
                        @error('phone')<div class="u-err">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="u-btn u-btn-primary u-btn-block"><i class="fas fa-save"></i> Simpan Data</button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="u-card u-card-pad mb-3">
                <h2 class="u-card-title">{{ $customer->has_password ? 'Ganti password' : 'Buat password' }}</h2>
                @if ($customer->google_uid)
                    <div class="u-note info"><i class="fab fa-google mt-1"></i><span>{{ $customer->has_password ? 'Anda bisa masuk dengan Google atau dengan email + password.' : 'Saat ini Anda masuk dengan Google. Buat password jika ingin juga bisa masuk dengan email.' }}</span></div>
                @endif
                <form action="{{ route('account.profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')
                    @if ($customer->has_password)
                        <div class="mb-3">
                            <label class="form-label" for="current_password">Password sekarang</label>
                            <div class="u-pass">
                                <input type="password" class="form-control" id="current_password" name="current_password" required autocomplete="current-password">
                                <button type="button" data-toggle-pass="current_password">Lihat</button>
                            </div>
                            @error('current_password')<div class="u-err">{{ $message }}</div>@enderror
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label" for="password">Password baru</label>
                        <div class="u-pass">
                            <input type="password" class="form-control" id="password" name="password" required minlength="8" autocomplete="new-password">
                            <button type="button" data-toggle-pass="password">Lihat</button>
                        </div>
                        <div class="form-hint">Minimal 8 huruf, campuran huruf dan angka. Contoh: <b>Bali2025</b></div>
                        @error('password')<div class="u-err">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password_confirmation">Ketik ulang password baru</label>
                        <div class="u-pass">
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">
                            <button type="button" data-toggle-pass="password_confirmation">Lihat</button>
                        </div>
                    </div>
                    <button type="submit" class="u-btn u-btn-primary u-btn-block"><i class="fas fa-key"></i> Simpan Password</button>
                </form>
            </div>

            <form action="{{ route('customer.logout') }}" method="POST" data-confirm="Yakin ingin keluar dari akun?">
                @csrf
                <button type="submit" class="u-btn u-btn-danger u-btn-block u-btn-lg"><i class="fas fa-sign-out-alt"></i> Keluar dari Akun</button>
            </form>
        </div>
    </div>
@endsection
