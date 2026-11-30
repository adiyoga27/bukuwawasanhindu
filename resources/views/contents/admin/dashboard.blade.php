@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    @php $hour = (int) now()->timezone('Asia/Makassar')->format('H'); @endphp
    <div class="adm-page-head">
        <div>
            <h1>{{ $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam')) }}, {{ auth()->user()?->name ?? 'Admin' }} 👋</h1>
            <p>Ringkasan toko Anda hari ini. Mulai dari tombol pintas di bawah untuk menambah data dengan cepat.</p>
        </div>
        <div class="adm-page-actions">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="btn btn-light"><i class="bx bx-world"></i> Lihat Website</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-6 col-xl-3"><a href="{{ url('admin/products') }}" class="card adm-stat mb-0"><span class="adm-stat-icon tone-blue"><i class="bx bx-book-open"></i></span><div><b>{{ $stats['books'] }}</b><small>Buku ({{ $stats['books_active'] }} tampil)</small></div></a></div>
        <div class="col-sm-6 col-xl-3"><a href="{{ url('admin/stocks') }}" class="card adm-stat mb-0"><span class="adm-stat-icon {{ $stats['out_of_stock'] ? 'tone-red' : 'tone-green' }}"><i class="bx bx-package"></i></span><div><b>{{ $stats['out_of_stock'] }}</b><small>Buku stok habis</small></div></a></div>
        <div class="col-sm-6 col-xl-3"><a href="{{ url('admin/articles') }}" class="card adm-stat mb-0"><span class="adm-stat-icon tone-violet"><i class="bx bx-news"></i></span><div><b>{{ $stats['articles'] }}</b><small>Artikel{{ $stats['articles_draft'] ? ' (' . $stats['articles_draft'] . ' draf)' : '' }}</small></div></a></div>
        <div class="col-sm-6 col-xl-3"><a href="{{ url('admin/testimonies') }}" class="card adm-stat mb-0"><span class="adm-stat-icon tone-amber"><i class="bx bx-message-square-dots"></i></span><div><b>{{ $stats['testimonies'] }}</b><small>Testimoni</small></div></a></div>
    </div>

    <h2 class="h6 text-muted text-uppercase mt-4 mb-3" style="letter-spacing:.08em">Tombol Pintas</h2>
    <div class="row g-3">
        <div class="col-6 col-lg-3"><a href="{{ url('admin/products/create') }}" class="adm-quick"><i class="bx bx-book text-primary"></i><b>Tambah Buku</b><small>Masukkan judul, harga, foto & link marketplace.</small></a></div>
        <div class="col-6 col-lg-3"><a href="{{ url('admin/articles') }}?tambah=1" class="adm-quick"><i class="bx bx-pen" style="color:#7c3aed"></i><b>Tulis Artikel</b><small>Artikel membantu website muncul di Google.</small></a></div>
        <div class="col-6 col-lg-3"><a href="{{ url('admin/quotes') }}?tambah=1" class="adm-quick"><i class="bx bxs-quote-alt-left" style="color:#d97706"></i><b>Tambah Kutipan</b><small>{{ $stats['quotes'] }} kutipan aktif di homepage.</small></a></div>
        <div class="col-6 col-lg-3"><a href="{{ url('admin/stocks') }}" class="adm-quick"><i class="bx bx-package text-success"></i><b>Atur Stok</b><small>Catat buku masuk & terjual.</small></a></div>
    </div>

    <div class="row g-3 mt-1">
        <div class="col-lg-6">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="adm-card-head"><h2><i class="bx bx-error text-warning"></i> Stok Menipis</h2><a href="{{ url('admin/stocks') }}" class="small">Semua stok</a></div>
                    @if ($lowStock->isEmpty())
                        <div class="adm-empty"><i class="bx bx-check-circle text-success"></i>Semua stok aman.</div>
                    @else
                        <ul class="adm-list">
                            @foreach ($lowStock as $p)
                                <li>
                                    <div class="adm-cell-media flex-grow-1" style="min-width:0">
                                        @if ($p->thumbnail)<img src="{{ url('storage/' . $p->thumbnail) }}" alt="">@else<span class="adm-ph"><i class="bx bx-image"></i></span>@endif
                                        <div><b>{{ $p->title }}</b><small>Stok: {{ $p->current_stock }} pcs</small></div>
                                    </div>
                                    <a href="{{ url('admin/stocks/' . $p->id) }}" class="btn btn-soft-primary btn-sm">Tambah stok</a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100 mb-0">
                <div class="card-body">
                    <div class="adm-card-head"><h2><i class="bx bx-time-five text-primary"></i> Buku Terbaru</h2><a href="{{ url('admin/products') }}" class="small">Semua buku</a></div>
                    @if ($seoMissing)
                        <div class="adm-tip mb-2"><i class="bx bx-search-alt"></i><div><b>{{ $seoMissing }} buku</b> belum lengkap SEO-nya (focus keyword / meta description). Lengkapi lewat tombol Edit agar lebih mudah ditemukan di Google.</div></div>
                    @endif
                    <ul class="adm-list">
                        @foreach ($latestBooks as $p)
                            <li>
                                <div class="adm-cell-media flex-grow-1" style="min-width:0">
                                    @if ($p->thumbnail)<img src="{{ url('storage/' . $p->thumbnail) }}" alt="">@else<span class="adm-ph"><i class="bx bx-image"></i></span>@endif
                                    <div><b>{{ $p->title }}</b><small>{{ $p->created_at?->diffForHumans() }}</small></div>
                                </div>
                                <a href="{{ url('product/' . $p->slug) }}" target="_blank" rel="noopener" class="btn btn-light btn-icon" title="Lihat"><i class="bx bx-link-external"></i></a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-body">
            <div class="adm-card-head"><h2><i class="bx bx-line-chart text-primary"></i> Statistik Pengunjung Website</h2><small class="text-muted">Google Analytics</small></div>
            <!-- Loading Indicator -->
                    <div id="loading-indicator" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2">Memuat data pengunjung...</p>
                    </div>

                    <!-- Error Message -->
                    <div id="error-message" class="alert alert-danger d-none">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <span id="error-text">Data Google Analytics belum bisa dimuat.</span>
                    </div>

                    <!-- Analytics Content (initially hidden) -->
                    <div id="analytics-content" class="d-none">
                        <!-- Date Range Selector -->
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="start-date" class="form-label">Dari tanggal</label>
                                <input type="date" class="form-control" id="start-date"
                                    value="{{ date('Y-m-01') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="end-date" class="form-label">Sampai tanggal</label>
                                <input type="date" class="form-control" id="end-date" value="{{ date('Y-m-d') }}">
                            </div>
                            <div class="col-md-2 align-self-end">
                                <button class="btn btn-primary" id="apply-date-range">
                                    <i class="fas fa-sync-alt me-1"></i> Terapkan
                                </button>
                            </div>
                        </div>

                        <!-- Analytics Cards -->
                        <div class="row">
                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Pengunjung</p>
                                                <h4 class="mb-0" id="total-users">0</h4>
                                            </div>
                                            <div class="flex-shrink-0 align-self-center">
                                                <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                    <span class="avatar-title">
                                                        <i class="fas fa-users font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <div class="progress progress-sm">
                                                <div class="progress-bar bg-success" role="progressbar" id="user-growth-bar"
                                                    style="width: 0%" aria-valuenow="0" aria-valuemin="0"
                                                    aria-valuemax="100"></div>
                                            </div>
                                            <p class="mb-0 text-muted">Periode sebelumnya: <span class="fw-medium"
                                                    id="prev-period-users">0</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Kunjungan</p>
                                                <h4 class="mb-0" id="total-sessions">0</h4>
                                            </div>
                                            <div class="flex-shrink-0 align-self-center">
                                                <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                    <span class="avatar-title">
                                                        <i class="fas fa-globe font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <div class="progress progress-sm">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    id="session-growth-bar" style="width: 0%" aria-valuenow="0"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <p class="mb-0 text-muted">Periode sebelumnya: <span class="fw-medium"
                                                    id="prev-period-sessions">0</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Rata-rata Durasi</p>
                                                <h4 class="mb-0" id="avg-session-duration">0s</h4>
                                            </div>
                                            <div class="flex-shrink-0 align-self-center">
                                                <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                    <span class="avatar-title">
                                                        <i class="fas fa-clock font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <div class="progress progress-sm">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    id="duration-growth-bar" style="width: 0%" aria-valuenow="0"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <p class="mb-0 text-muted">Periode sebelumnya: <span class="fw-medium"
                                                    id="prev-period-duration">0s</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-3 col-md-6">
                                <div class="card mini-stats-wid">
                                    <div class="card-body">
                                        <div class="d-flex">
                                            <div class="flex-grow-1">
                                                <p class="text-muted fw-medium">Bounce Rate</p>
                                                <h4 class="mb-0" id="bounce-rate">0%</h4>
                                            </div>
                                            <div class="flex-shrink-0 align-self-center">
                                                <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                                                    <span class="avatar-title">
                                                        <i class="fas fa-sign-out-alt font-size-24"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <div class="progress progress-sm">
                                                <div class="progress-bar bg-danger" role="progressbar"
                                                    id="bounce-rate-bar" style="width: 0%" aria-valuenow="0"
                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <p class="mb-0 text-muted">Periode sebelumnya: <span class="fw-medium"
                                                    id="prev-period-bounce">0%</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Charts Row -->
                        <div class="row">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Pengunjung & Kunjungan</h4>
                                        <div id="users-sessions-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Sumber Pengunjung</h4>
                                        <div id="traffic-sources-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Row -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Halaman Terpopuler</h4>
                                        <div class="table-responsive">
                                            <table class="table table-centered table-nowrap mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Halaman</th>
                                                        <th>Dilihat</th>
                                                        <th>% Perubahan</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="top-pages-table">
                                                    <tr>
                                                        <td colspan="3" class="text-center">Belum ada data</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Perangkat</h4>
                                        <div id="devices-chart" class="apex-charts" dir="ltr"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        </div>
    </div>
@endsection

@section('js')
    <!-- Apex Charts -->
    
    <script src="{{ asset('assets/libs/apexcharts/apexcharts.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            const $loadingIndicator = $('#loading-indicator');
            const $errorMessage = $('#error-message');
            const $analyticsContent = $('#analytics-content');
            const $errorText = $('#error-text');

            // Inisialisasi chart kosong
            initEmptyCharts();

            // Fetch data pertama kali saat page load
            fetchAnalyticsData();

            // Handler untuk apply date range
            $('#apply-date-range').on('click', function() {
                fetchAnalyticsData();
            });

            function fetchAnalyticsData() {
                const startDate = $('#start-date').val();
                const endDate = $('#end-date').val();

                $loadingIndicator.removeClass('d-none');
                $errorMessage.addClass('d-none');
                $analyticsContent.addClass('d-none');

                $.ajax({
                    url: `/admin/report/google-analytics/data`,
                    method: 'GET',
                    data: {
                        start_date: startDate,
                        end_date: endDate
                    },
                    dataType: 'json',
                    success: function(result) {
                        if (result.success) {
                            console.log(result.data);
                            updateSummaryCards(result.data);
                            initUsersSessionsChart(result.data.daily_data || []);
                            initTrafficSourcesChart(result.data.traffic_sources || []);
                            initDevicesChart(result.data.devices || []); // <== tambahin ini
                            renderTopPages(result.data.top_pages || []);
                            $analyticsContent.removeClass('d-none');
                        } else {
                            showError(result.message || 'Failed to fetch data');
                        }
                    },
                    error: function(xhr) {
                        console.error('AJAX Error:', xhr.responseText);
                        showError('Failed to load analytics data.');
                    },
                    complete: function() {
                        $loadingIndicator.addClass('d-none');
                    }
                });
            }

            function showError(message) {
                $errorText.text(message);
                $errorMessage.removeClass('d-none');
            }

            function initTrafficSourcesChart(trafficSources) {
                const labels = trafficSources.map(item => item.source);
                const series = trafficSources.map(item => item.sessions);

                const options = {
                    series: series,
                    chart: {
                        height: 350,
                        type: 'donut'
                    },
                    labels: labels,
                    colors: ['#4f6cec', '#2c3e50', '#e74c3c', '#3498db', '#2ecc71'],
                    legend: {
                        position: 'bottom'
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            chart: {
                                width: 200
                            },
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }]
                };

                $("#traffic-sources-chart").empty();
                new ApexCharts(document.querySelector("#traffic-sources-chart"), options).render();
            }

            function initEmptyCharts() {
                const emptyOptions = {
                    series: [],
                    chart: {
                        height: 350,
                        type: 'line'
                    },
                    xaxis: {
                        categories: []
                    }
                };
                new ApexCharts(document.querySelector("#users-sessions-chart"), emptyOptions).render();
                new ApexCharts(document.querySelector("#traffic-sources-chart"), {
                    series: [],
                    chart: {
                        height: 350,
                        type: 'donut'
                    }
                }).render();
                new ApexCharts(document.querySelector("#devices-chart"), {
                    series: [],
                    chart: {
                        height: 350,
                        type: 'radialBar'
                    }
                }).render();
            }

            function updateSummaryCards(data) {
                $('#total-users').text(data.total_users?.toLocaleString() || '0');
                $('#prev-period-users').text(data.prev_users?.toLocaleString() || '0');

                $('#total-sessions').text(data.total_views?.toLocaleString() || '0');
                $('#prev-period-sessions').text(data.prev_views?.toLocaleString() || '0');

                $('#avg-session-duration').text(formatDuration(data.avg_duration || 0));
                $('#prev-period-duration').text(formatDuration(data.prev_avg_duration || 0));

                $('#bounce-rate').text((data.bounce_rate || 0) + '%');
                $('#prev-period-bounce').text((data.prev_bounce_rate || 0) + '%');
            }

            function formatDuration(seconds) {
                if (!seconds) return '0s';
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return mins > 0 ? `${mins}m ${secs}s` : `${secs}s`;
            }
function initDevicesChart(devices) {
    const labels = devices.map(item => item.device);
    const series = devices.map(item => item.sessions);

    const options = {
        series: series,
        chart: {
            height: 350,
            type: 'donut'
        },
        labels: labels,
        colors: ['#4f6cec', '#2ecc71', '#f39c12'],
        legend: {
            position: 'bottom'
        },
        responsive: [{
            breakpoint: 480,
            options: {
                chart: { width: 200 },
                legend: { position: 'bottom' }
            }
        }]
    };

    $("#devices-chart").empty();
    new ApexCharts(document.querySelector("#devices-chart"), options).render();
}

            function renderTopPages(topPages) {
                const $table = $('#top-pages-table');
                $table.empty();

                if (topPages.length === 0) {
                    $table.append('<tr><td colspan="3" class="text-center">No data available</td></tr>');
                    return;
                }

                topPages.forEach(page => {
                    $table.append(`
            <tr>
                <td>
                    <strong>${page.title || '(no title)'}</strong><br>
                    <small class="text-muted">${page.path}</small>
                </td>
                <td>${page.views.toLocaleString()}</td>
                <td>-</td>
            </tr>
        `);
                });
            }

            function initUsersSessionsChart(dailyData) {
                const dates = dailyData.map(item => {
                    const date = new Date(item.date);
                    return `${date.getDate()}/${date.getMonth() + 1}`;
                });

                const users = dailyData.map(item => parseInt(item.users || 0));
                const sessions = dailyData.map(item => parseInt(item.views || 0));

                const options = {
                    series: [{
                            name: 'Users',
                            data: users
                        },
                        {
                            name: 'Sessions',
                            data: sessions
                        }
                    ],
                    chart: {
                        height: 350,
                        type: 'area',
                        toolbar: {
                            show: false
                        }
                    },
                    colors: ['#4f6cec', '#ffd166'],
                    stroke: {
                        curve: 'smooth',
                        width: 2
                    },
                    dataLabels: {
                        enabled: false
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.45,
                            opacityTo: 0.05,
                            stops: [20, 100, 100, 100]
                        }
                    },
                    xaxis: {
                        categories: dates
                    },
                    tooltip: {
                        shared: true
                    }
                };

                $("#users-sessions-chart").empty();
                new ApexCharts(document.querySelector("#users-sessions-chart"), options).render();
            }
        });
    </script>
@endsection
