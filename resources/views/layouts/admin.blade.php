@php
    $adminUser = auth()->user();
    $adminInitial = mb_strtoupper(mb_substr($adminUser?->name ?? 'A', 0, 1));
    $navItems = [
        ['group' => 'Utama'],
        ['url' => 'admin', 'match' => ['admin'], 'icon' => 'bx-grid-alt', 'label' => 'Dashboard'],

        ['group' => 'Katalog Buku'],
        ['url' => 'admin/products', 'match' => ['admin/products*'], 'icon' => 'bx-book-open', 'label' => 'Daftar Buku'],
        ['url' => 'admin/categories', 'match' => ['admin/categories*'], 'icon' => 'bx-purchase-tag', 'label' => 'Kategori Buku'],
        ['url' => 'admin/stocks', 'match' => ['admin/stocks*'], 'icon' => 'bx-package', 'label' => 'Stok Buku'],

        ['group' => 'Buku Digital'],
        ['url' => 'admin/digital-books', 'match' => ['admin/digital-books*'], 'icon' => 'bx-tab', 'label' => 'Daftar Buku Digital'],
        ['url' => 'admin/digital-orders', 'match' => ['admin/digital-orders*'], 'icon' => 'bx-receipt', 'label' => 'Pesanan Digital', 'badge' => $pendingDigitalOrders ?? 0],

        ['group' => 'Konten Website'],
        ['url' => 'admin/articles', 'match' => ['admin/articles*'], 'icon' => 'bx-news', 'label' => 'Artikel'],
        ['url' => 'admin/category-article', 'match' => ['admin/category-article*'], 'icon' => 'bx-folder', 'label' => 'Kategori Artikel'],
        ['url' => 'admin/quotes', 'match' => ['admin/quotes*'], 'icon' => 'bxs-quote-alt-left', 'label' => 'Kutipan'],
        ['url' => 'admin/faqs', 'match' => ['admin/faqs*'], 'icon' => 'bx-help-circle', 'label' => 'FAQ'],
        ['url' => 'admin/testimonies', 'match' => ['admin/testimonies*'], 'icon' => 'bx-message-square-dots', 'label' => 'Testimoni'],

        ['group' => 'Pengaturan'],
        ['url' => 'admin/configs', 'match' => ['admin/configs'], 'icon' => 'bx-cog', 'label' => 'Info Toko & SEO'],
        ['url' => 'admin/configs/about', 'match' => ['admin/configs/about'], 'icon' => 'bx-info-circle', 'label' => 'Halaman Tentang Kami'],
        ['url' => 'admin/configs/how-to-purchase', 'match' => ['admin/configs/how-to-purchase'], 'icon' => 'bx-cart', 'label' => 'Halaman Cara Pembelian'],

        ['group' => 'Pengguna'],
        ['url' => 'admin/users', 'match' => ['admin/users*', 'admin/customers*'], 'icon' => 'bx-group', 'label' => 'Kelola Pengguna'],

        ['group' => 'Log System'],
        ['url' => 'admin/logs/users', 'match' => ['admin/logs/users*'], 'icon' => 'bx-user-check', 'label' => 'Log User'],
        ['url' => 'admin/logs/audit', 'match' => ['admin/logs/audit*'], 'icon' => 'bx-history', 'label' => 'Log Audit'],
        ['url' => 'admin/logs/errors', 'match' => ['admin/logs/errors*'], 'icon' => 'bx-bug', 'label' => 'Log Errors'],
    ];
    $pageTitle = trim($__env->yieldContent('title')) ?: 'Admin';
@endphp
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <title>{{ $pageTitle }} · Admin Buku Wawasan Hindu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ url('assets/images/favicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ url('assets/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ url('assets/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css" rel="stylesheet">
    @yield('css')
    <link href="{{ url('assets/admin/admin.css') }}?v={{ filemtime(public_path('assets/admin/admin.css')) }}" rel="stylesheet" type="text/css" />
</head>

<body>
    <aside class="adm-sidebar" id="admSidebar">
        <a href="{{ url('admin') }}" class="adm-brand">
            <span class="adm-brand-logo"><i class="bx bx-book-open"></i></span>
            <span><b>Buku Wawasan Hindu</b><small>Panel Admin</small></span>
        </a>
        <nav class="adm-nav">
            @foreach ($navItems as $item)
                @if (isset($item['group']))
                    <div class="adm-nav-group">{{ $item['group'] }}</div>
                @else
                    <a href="{{ url($item['url']) }}" class="{{ request()->is(...$item['match']) ? 'active' : '' }}">
                        <i class="bx {{ $item['icon'] }}"></i> <span>{{ $item['label'] }}</span>
                        @if (!empty($item['badge']))<span class="adm-nav-badge">{{ $item['badge'] }}</span>@endif
                    </a>
                @endif
            @endforeach
        </nav>
        <div class="adm-sidebar-foot">
            <a href="{{ url('/') }}" target="_blank" rel="noopener"><i class="bx bx-link-external"></i> Lihat Website</a>
        </div>
    </aside>
    <div class="adm-backdrop" id="admBackdrop"></div>

    <div class="adm-main">
        <header class="adm-topbar" id="admTopbar">
            <button type="button" class="adm-burger" id="admBurger" aria-label="Buka menu"><i class="bx bx-menu"></i></button>
            <div class="adm-crumb">Admin &nbsp;/&nbsp; <b>{{ $pageTitle }}</b></div>
            <div class="adm-topbar-right">
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-light btn-sm d-none d-md-inline-flex">
                    <i class="bx bx-world"></i> Lihat Website
                </a>
                <div class="dropdown">
                    <button type="button" class="adm-user-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="adm-avatar">{{ $adminInitial }}</span>
                        <span>{{ $adminUser?->name ?? 'Admin' }}</span>
                        <i class="bx bx-chevron-down"></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="border-radius:14px;min-width:220px">
                        <div class="px-2 py-2 small text-muted">Masuk sebagai<br><b class="text-dark">{{ $adminUser?->email }}</b></div>
                        <div class="dropdown-divider"></div>
                        <form action="{{ url('logout') }}" method="post">
                            @csrf
                            <button class="dropdown-item text-danger rounded-3" type="submit"><i class="bx bx-log-out me-1"></i> Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="adm-content">
            @yield('content')
        </main>

        <footer class="adm-foot">&copy; {{ date('Y') }} Buku Wawasan Hindu · Panel Admin</footer>
    </div>

    <script src="{{ url('assets/libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ url('assets/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ url('assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script>
        (function () {
            // Sidebar mobile
            var body = document.body;
            document.getElementById('admBurger').addEventListener('click', function () { body.classList.add('adm-nav-open'); });
            document.getElementById('admBackdrop').addEventListener('click', function () { body.classList.remove('adm-nav-open'); });

            // Topbar shadow saat scroll
            var topbar = document.getElementById('admTopbar');
            window.addEventListener('scroll', function () { topbar.classList.toggle('scrolled', window.scrollY > 8); }, { passive: true });

            // Tabel: pencarian + halaman (bahasa Indonesia)
            window.admDataTable = function (selector, options) {
                if (!window.jQuery || !$.fn.DataTable) return null;
                return $(selector).DataTable(Object.assign({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 10,
                    lengthMenu: [10, 25, 50, 100],
                    language: {
                        search: '', searchPlaceholder: 'Cari...',
                        lengthMenu: 'Tampilkan _MENU_ data',
                        info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                        infoEmpty: 'Tidak ada data', infoFiltered: '(disaring dari _MAX_ data)',
                        zeroRecords: 'Data tidak ditemukan. Coba kata kunci lain.',
                        emptyTable: 'Belum ada data. Klik tombol "Tambah" untuk mulai mengisi.',
                        paginate: { previous: '‹', next: '›' }
                    }
                }, options || {}));
            };
            $(function () {
                $('table.js-datatable').each(function () { admDataTable(this, { order: [] }); });
                // ?tambah=1 dari tombol pintas dashboard → langsung buka form tambah
                if (new URLSearchParams(location.search).get('tambah')) {
                    var m = document.getElementById('addFormModal') || document.getElementById('addQuoteModal');
                    if (m) bootstrap.Modal.getOrCreateInstance(m).show();
                }
            });

            // Konfirmasi hapus yang ramah (pakai atribut data-confirm pada <form>)
            document.addEventListener('submit', function (e) {
                var form = e.target;
                if (!form.matches('form[data-confirm]') || form.dataset.confirmed) return;
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Yakin ingin menghapus?',
                    text: form.dataset.confirm,
                    showCancelButton: true,
                    confirmButtonText: 'Ya, hapus',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#e5484d',
                    reverseButtons: true
                }).then(function (r) {
                    if (r.isConfirmed) { form.dataset.confirmed = '1'; form.submit(); }
                });
            }, true);

            // Jaga sesi tetap aktif selama ada form di halaman (cegah "sesi kedaluwarsa" saat mengetik lama)
            if (document.querySelector('main form[method="POST"], main form[method="post"]')) {
                setInterval(function () {
                    fetch(@json(route('admin.ping')), { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(function (r) {
                            if (r.status === 401 || r.redirected) {
                                Swal.fire({ icon: 'warning', title: 'Sesi login habis', text: 'Anda sudah keluar otomatis. Salin dulu isian penting Anda, lalu login ulang di tab baru sebelum menyimpan.' });
                            }
                        }).catch(function () {});
                }, 10 * 60 * 1000);
            }

            // Preview gambar untuk input file di dalam .adm-upload
            document.addEventListener('change', function (e) {
                var input = e.target;
                if (!input.matches('.adm-upload input[type=file]')) return;
                var box = input.closest('.adm-upload');
                var img = box.querySelector('.adm-upload-preview');
                var label = box.querySelector('.adm-upload-name');
                var file = input.files && input.files[0];
                if (label) label.textContent = file ? file.name : '';
                if (img && file && file.type.indexOf('image') === 0) {
                    img.src = URL.createObjectURL(file);
                    img.classList.add('show');
                }
            });
        })();
    </script>

    @yield('js')

    <script>
        $(function () {
            @if (session('error'))
                Swal.fire({ icon: 'error', title: 'Gagal', text: @json(session('error')), confirmButtonText: 'OK' });
            @endif
            @if (session('success'))
                Swal.fire({ icon: 'success', title: 'Berhasil', text: @json(session('success')), timer: 2200, showConfirmButton: false });
            @endif
            @if ($errors->any())
                Swal.fire({
                    icon: 'error',
                    title: 'Data belum lengkap',
                    html: @json('<ul style="text-align:left;margin:0;padding-left:1.1rem">' . collect($errors->all())->map(fn ($e) => '<li>' . e($e) . '</li>')->implode('') . '</ul>'),
                    confirmButtonText: 'Perbaiki'
                });
            @endif
        });
    </script>
</body>

</html>
