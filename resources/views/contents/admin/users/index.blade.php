@extends('layouts.admin')
@php use App\Models\User; @endphp
@section('title', 'Kelola Pengguna')
@section('css')
    <style>
        .usr-tabs { display: flex; flex-wrap: wrap; gap: .4rem; margin-bottom: 1rem; }
        .usr-tabs a { display: inline-flex; align-items: center; gap: .45rem; padding: .5rem .95rem; border-radius: 50px; background: #fff; border: 1px solid var(--a-line); color: var(--a-text, #333); font-weight: 600; font-size: .88rem; text-decoration: none; }
        .usr-tabs a span { background: var(--a-bg); border-radius: 50px; padding: 0 .5rem; font-size: .75rem; }
        .usr-tabs a.on { background: var(--a-primary); border-color: var(--a-primary); color: #fff; }
        .usr-tabs a.on span { background: rgba(255, 255, 255, .22); }
        .usr-role { display: inline-flex; align-items: center; gap: .3rem; font-size: .75rem; font-weight: 700; padding: .25rem .6rem; border-radius: 50px; }
        .usr-role.admin { background: #ede9fe; color: #6d28d9; }
        .usr-role.customer { background: #e0f2fe; color: #0369a1; }
        .usr-av { width: 42px; height: 42px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; flex: 0 0 42px; overflow: hidden; }
        .usr-av.admin { background: #ede9fe; color: #6d28d9; }
        .usr-av.customer { background: #e0f2fe; color: #0369a1; }
        .usr-av img { width: 100%; height: 100%; object-fit: cover; }
        .usr-me { font-size: .68rem; background: #fef3c7; color: #92400e; border-radius: 50px; padding: .05rem .45rem; font-weight: 700; margin-left: .3rem; }
        .usr-off { opacity: .6; }
        .dropdown-menu .dropdown-item { display: flex; align-items: center; gap: .5rem; font-size: .88rem; }
        .dropdown-menu form { margin: 0; }
    </style>
@endsection
@section('content')
    <div class="adm-page-head">
        <div>
            <h1>Kelola Pengguna</h1>
            <p>Semua akun admin dan pembeli. Tambah akun, ubah data, reset password, ubah role, atau nonaktifkan akun.</p>
        </div>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bx bx-user-plus"></i> Tambah Pengguna</button>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger"><i class="bx bx-error-circle"></i> {{ $errors->first() }}</div>
    @endif

    <div class="usr-tabs">
        @foreach (['all' => 'Semua', 'admin' => 'Admin', 'customer' => 'Pembeli'] as $k => $label)
            <a href="{{ route('admin.users.index', $k === 'all' ? [] : ['tab' => $k]) }}" class="{{ $tab === $k ? 'on' : '' }}">{{ $label }} <span>{{ $counts[$k] }}</span></a>
        @endforeach
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover w-100 js-datatable align-middle">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Login terakhir</th>
                        <th>Terdaftar</th>
                        <th class="text-end" data-orderable="false">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $r)
                        @php
                            $isMe = $r['type'] === 'admin' && $r['id'] === $meId;
                            $key = ['type' => $r['type'], 'id' => $r['id']];
                            $other = $r['type'] === 'admin' ? 'customer' : 'admin';
                        @endphp
                        <tr class="{{ $r['active'] ? '' : 'usr-off' }}">
                            <td>
                                <div class="adm-cell-media">
                                    <span class="usr-av {{ $r['type'] }}">
                                        @if ($r['avatar'])<img src="{{ $r['avatar'] }}" alt="" referrerpolicy="no-referrer">@else{{ mb_strtoupper(mb_substr($r['name'], 0, 1)) }}@endif
                                    </span>
                                    <div>
                                        <b>{{ $r['name'] }}@if ($isMe)<span class="usr-me">Anda</span>@endif</b>
                                        <small>{{ $r['email'] }}{{ $r['phone'] ? ' · ' . $r['phone'] : '' }}</small>
                                        @if ($r['google'])<small class="d-block"><i class="bx bxl-google"></i> Terhubung Google</small>@endif
                                    </div>
                                </div>
                            </td>
                            <td data-order="{{ $r['type'] }}">
                                <span class="usr-role {{ $r['type'] }}"><i class="bx {{ $r['type'] === 'admin' ? 'bx-shield-quarter' : 'bx-user' }}"></i> {{ User::ROLES[$r['type']] }}</span>
                                @if ($r['type'] === 'customer')<small class="d-block text-muted mt-1">{{ $r['books'] }} buku · {{ $r['orders'] }} pesanan</small>@endif
                            </td>
                            <td data-order="{{ (int) $r['active'] }}">{!! $r['active'] ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-danger">Nonaktif</span>' !!}</td>
                            <td data-order="{{ $r['last_login']?->timestamp ?? 0 }}">{{ $r['last_login'] ? $r['last_login']->diffForHumans() : '-' }}</td>
                            <td data-order="{{ $r['created']?->timestamp ?? 0 }}">{{ $r['created']?->format('d/m/Y') ?? '-' }}</td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-soft-primary btn-sm dropdown-toggle js-dd" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-cog"></i> Kelola</button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        @if ($r['type'] === 'customer')
                                            <li><a class="dropdown-item" href="{{ route('admin.customers.show', $r['id']) }}"><i class="bx bx-book-open"></i> Detail & koleksi buku</a></li>
                                        @endif
                                        <li><button type="button" class="dropdown-item js-edit" data-url="{{ route('admin.users.update', $key) }}" data-name="{{ $r['name'] }}" data-email="{{ $r['email'] }}" data-phone="{{ $r['phone'] }}" data-type="{{ $r['type'] }}"><i class="bx bx-edit"></i> Ubah data</button></li>
                                        <li><button type="button" class="dropdown-item js-pass" data-url="{{ route('admin.users.password', $key) }}" data-name="{{ $r['name'] }}"><i class="bx bx-key"></i> Reset password</button></li>
                                        @unless ($isMe)
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form action="{{ route('admin.users.role', $key) }}" method="POST" data-confirm="{{ $other === 'admin' ? $r['name'] . ' akan dijadikan ADMIN dan bisa membuka panel admin. Akun pembelinya disimpan tapi tidak dipakai login lagi.' : $r['name'] . ' akan dijadikan PEMBELI dan tidak bisa membuka panel admin lagi.' }}">
                                                    @csrf
                                                    <input type="hidden" name="role" value="{{ $other }}">
                                                    <button type="submit" class="dropdown-item"><i class="bx {{ $other === 'admin' ? 'bx-shield-quarter' : 'bx-user' }}"></i> Jadikan {{ User::ROLES[$other] }}</button>
                                                </form>
                                            </li>
                                            <li>
                                                <form action="{{ route('admin.users.toggle', $key) }}" method="POST" @if ($r['active']) data-confirm="{{ $r['name'] }} tidak akan bisa login sampai diaktifkan kembali." @endif>
                                                    @csrf
                                                    <button type="submit" class="dropdown-item {{ $r['active'] ? 'text-warning' : 'text-success' }}"><i class="bx {{ $r['active'] ? 'bx-block' : 'bx-check-circle' }}"></i> {{ $r['active'] ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                                </form>
                                            </li>
                                            @if ($r['type'] === 'admin' || (!$r['books'] && !$r['orders']))
                                                <li>
                                                    <form action="{{ route('admin.users.destroy', $key) }}" method="POST" data-confirm="Akun {{ $r['name'] }} akan dihapus permanen.">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item text-danger"><i class="bx bx-trash"></i> Hapus akun</button>
                                                    </form>
                                                </li>
                                            @endif
                                        @endunless
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tambah pengguna --}}
    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="{{ route('admin.users.store') }}" method="POST">
                @csrf
                <div class="modal-header"><h5 class="modal-title"><i class="bx bx-user-plus"></i> Tambah Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <div class="d-flex gap-2">
                            @foreach (User::ROLES as $k => $label)
                                <input type="radio" class="btn-check" name="role" id="role-{{ $k }}" value="{{ $k }}" @checked(old('role', 'customer') === $k)>
                                <label class="btn btn-outline-primary flex-fill" for="role-{{ $k }}"><i class="bx {{ $k === 'admin' ? 'bx-shield-quarter' : 'bx-user' }}"></i> {{ $label }}</label>
                            @endforeach
                        </div>
                        <small class="text-muted">Admin bisa membuka panel admin. Pembeli hanya bisa membeli & membaca buku.</small>
                    </div>
                    <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" value="{{ old('name') }}" required minlength="2" maxlength="100"></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="{{ old('email') }}" required></div>
                    <div class="mb-3 js-phone"><label class="form-label">No. WhatsApp <small class="text-muted">(opsional)</small></label><input type="tel" name="phone" class="form-control" value="{{ old('phone') }}" maxlength="20"></div>
                    <div><label class="form-label">Password</label>
                        <div class="input-group"><input type="text" name="password" class="form-control js-passinput" required minlength="8" placeholder="Min. 8 karakter"><button type="button" class="btn btn-light js-gen" title="Buat acak"><i class="bx bx-shuffle"></i></button></div>
                        <small class="text-muted">Bisa juga login dengan Google bila emailnya akun Google.</small>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>

    {{-- Ubah data --}}
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-header"><h5 class="modal-title"><i class="bx bx-edit"></i> Ubah Data Pengguna</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="name" class="form-control" required minlength="2" maxlength="100"></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="js-phone"><label class="form-label">No. WhatsApp</label><input type="tel" name="phone" class="form-control" maxlength="20"></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>

    {{-- Reset password --}}
    <div class="modal fade" id="passModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" method="POST" id="passForm">
                @csrf
                <div class="modal-header"><h5 class="modal-title"><i class="bx bx-key"></i> Reset Password <span id="passName" class="text-muted fw-normal"></span></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="input-group"><input type="text" name="password" class="form-control js-passinput" required minlength="8" placeholder="Password baru (min. 8)"><button type="button" class="btn btn-light js-gen" title="Buat acak"><i class="bx bx-shuffle"></i></button></div>
                    <small class="text-muted">Setelah disimpan, beritahukan password baru ke pemilik akun lewat WhatsApp.</small>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Simpan Password</button></div>
            </form>
        </div>
    </div>
@endsection

@section('js')
    <script>
        (function () {
            function gen() {
                var c = 'abcdefghjkmnpqrstuvwxyz23456789', s = '', a = new Uint32Array(10);
                crypto.getRandomValues(a);
                for (var i = 0; i < 10; i++) s += c[a[i] % c.length];
                return s;
            }
            document.querySelectorAll('.js-gen').forEach(function (b) {
                b.addEventListener('click', function () { b.parentNode.querySelector('.js-passinput').value = gen(); });
            });

            // No. WhatsApp hanya untuk pembeli
            var add = document.getElementById('addModal');
            function syncRole() { add.querySelector('.js-phone').style.display = add.querySelector('[name=role]:checked').value === 'customer' ? '' : 'none'; }
            add.querySelectorAll('[name=role]').forEach(function (r) { r.addEventListener('change', syncRole); });
            syncRole();

            // Menu "Kelola": posisi fixed agar tidak terpotong tabel. Instance dibuat (fase capture)
            // sebelum handler bawaan Bootstrap, juga untuk baris di halaman tabel lain.
            document.addEventListener('click', function (e) {
                var t = e.target.closest('.js-dd');
                if (t) bootstrap.Dropdown.getOrCreateInstance(t, { popperConfig: { strategy: 'fixed' } });
            }, true);

            var editM = new bootstrap.Modal('#editModal'), passM = new bootstrap.Modal('#passModal');
            var ef = document.getElementById('editForm'), pf = document.getElementById('passForm');
            document.addEventListener('click', function (e) {
                var b = e.target.closest('.js-edit, .js-pass');
                if (!b) return;
                if (b.classList.contains('js-edit')) {
                    ef.action = b.dataset.url;
                    ef.elements['name'].value = b.dataset.name;
                    ef.elements['email'].value = b.dataset.email;
                    ef.elements['phone'].value = b.dataset.phone || '';
                    ef.querySelector('.js-phone').style.display = b.dataset.type === 'customer' ? '' : 'none';
                    editM.show();
                } else {
                    pf.action = b.dataset.url;
                    pf.elements['password'].value = '';
                    document.getElementById('passName').textContent = '· ' + b.dataset.name;
                    passM.show();
                }
            });

            @if ($errors->any() && old('role'))
                new bootstrap.Modal('#addModal').show();
            @endif
        })();
    </script>
@endsection
