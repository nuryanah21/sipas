@extends('layouts.app')

@section('title', 'Dashboard')

@section('page_heading', 'Dashboard')

@section('content')

    <!-- WELCOME -->
    <div class="mb-4">
        <h4 class="fw-bold">Selamat Datang di SIPAS</h4>

        <p class="text-secondary">
            Sistem pengelolaan, visualisasi, dan analisis data penyebaran sampah.
        </p>
    </div>

    <!-- STATISTIK -->
    <div class="row g-4 mb-4">

        <!-- DATA SAMPAH -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-secondary">Total Data Sampah</small>
                        <h3 class="fw-bold mt-2">{{ $total_data_sampah }}</h3>
                        <small class="text-secondary">Data terkelola</small>
                    </div>

                    <div class="stat-icon icon-green">
                        <i class="bi bi-recycle"></i>
                    </div>

                </div>
            </div>
        </div>

        <!-- LAPORAN -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-secondary">Total Laporan</small>
                        <h3 class="fw-bold mt-2">{{ $total_laporan }}</h3>
                        <small class="text-secondary">Laporan masyarakat</small>
                    </div>

                    <div class="stat-icon icon-blue">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>

                </div>
            </div>
        </div>

        <!-- LOKASI -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-secondary">Total Lokasi</small>
                        <h3 class="fw-bold mt-2">{{ $total_lokasi }}</h3>
                        <small class="text-secondary">Lokasi terdata</small>
                    </div>

                    <div class="stat-icon icon-orange">
                        <i class="bi bi-geo-alt"></i>
                    </div>

                </div>
            </div>
        </div>

        <!-- ANALISIS -->
        <div class="col-md-6 col-xl-3">
            <div class="card stat-card p-3">
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <small class="text-secondary">Analisis</small>
                        <h3 class="fw-bold mt-2">0</h3>
                        <small class="text-secondary">Analisis tersimpan</small>
                    </div>

                    <div class="stat-icon icon-purple">
                        <i class="bi bi-bar-chart"></i>
                    </div>

                </div>
            </div>
        </div>

    </div>

    <!-- GRAFIK DAN RINGKASAN -->
    <div class="row g-4 mb-4">

        <!-- GRAFIK -->
        <div class="col-xl-8">

            <div class="card card-custom p-4">

                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>
                        <h5 class="fw-bold mb-1">Statistik Data Sampah</h5>

                        <small class="text-secondary">
                            Grafik ringkasan data sampah
                        </small>
                    </div>

                    <span class="badge bg-success-subtle text-success">
                        Overview
                    </span>

                </div>

                <canvas id="chartSampah" height="120"></canvas>

            </div>

        </div>

        <!-- RINGKASAN -->
        <div class="col-xl-4">

            <div class="card card-custom p-4 h-100">

                <h5 class="fw-bold mb-3">Ringkasan Laporan</h5>

                <div class="d-flex justify-content-between
                            align-items-center mb-3">

                    <span>Menunggu Verifikasi</span>

                    <span class="badge bg-warning text-dark">
                        {{ $menunggu }}
                    </span>

                </div>

                <hr>

                <div class="d-flex justify-content-between
                            align-items-center mb-3">

                    <span>Dalam Penanganan</span>

                    <span class="badge bg-primary">
                        {{ $diverifikasi + $ditangani }}
                    </span>

                </div>

                <hr>

                <div class="d-flex justify-content-between
                            align-items-center mb-3">

                    <span>Selesai</span>

                    <span class="badge bg-success">
                        {{ $selesai }}
                    </span>

                </div>

                <hr>

                <div class="mt-auto">

                    <p class="text-secondary small mb-0">
                        Ringkasan laporan menampilkan jumlah laporan
                        berdasarkan status verifikasi dan penanganan.
                    </p>

                </div>

            </div>

        </div>

    </div>
     
    <!-- GRAFIK JENIS SAMPAH -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card card-custom p-4">

            <div class="mb-3">
                <h5 class="fw-bold mb-1">
                    Statistik Berdasarkan Jenis Sampah
                </h5>

                <small class="text-secondary">
                    Perbandingan jumlah data berdasarkan jenis sampah
                </small>
            </div>

            <div style="height: 350px;">
                <canvas id="chartJenisSampah"></canvas>
            </div>

        </div>
    </div>
</div>


<!-- DATA SAMPAH TERBARU -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card card-custom p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Data Sampah Terbaru</h5>
                    <small class="text-secondary">
                        5 data sampah terakhir yang tersimpan
                    </small>
                </div>

                <a href="{{ route('dataset.index') }}"
                   class="btn btn-sm btn-outline-success">
                    Lihat Semua
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Lokasi</th>
                            <th>Wilayah</th>
                            <th>Jenis Sampah</th>
                            <th>Volume</th>
                            <th>Tanggal Pengamatan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($data_terbaru as $data)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $data->nama_lokasi }}</td>
                                <td>{{ $data->wilayah }}</td>
                                <td>{{ $data->jenis_sampah }}</td>
                                <td>{{ $data->volume_sampah }} Kg</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($data->tanggal_pengamatan)->format('d-m-Y') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary">
                                    Belum ada data sampah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- LAPORAN SAMPAH TERBARU -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card card-custom p-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold mb-1">Laporan Sampah Terbaru</h5>
                    <small class="text-secondary">
                        5 laporan masyarakat terakhir
                    </small>
                </div>

                <a href="{{ route('laporan_sampah.index') }}"
                   class="btn btn-sm btn-outline-success">
                    Lihat Semua
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Pelapor</th>
                            <th>Nama Lokasi</th>
                            <th>Tanggal Laporan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($laporan_terbaru as $index => $laporan)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $laporan->nama_pelapor }}</td>
                                <td>{{ $laporan->nama_lokasi }}</td>
                                <td>
                                    {{ $laporan->tanggal_laporan }}
                                </td>
                                <td>
                                    @if ($laporan->status == 'Menunggu')
                                        <span class="badge bg-warning text-dark">
                                            Menunggu
                                        </span>
                                    @elseif ($laporan->status == 'Diverifikasi')
                                        <span class="badge bg-info">
                                            Diverifikasi
                                        </span>
                                    @elseif ($laporan->status == 'Ditangani')
                                        <span class="badge bg-primary">
                                            Ditangani
                                        </span>
                                    @else
                                        <span class="badge bg-success">
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('laporan_sampah.show', $laporan->id) }}"
                                       class="btn btn-sm btn-info">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary">
                                    Belum ada laporan sampah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- STATISTIK BERDASARKAN WILAYAH -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="card card-custom p-4">

            <div class="mb-3">
                <h5 class="fw-bold mb-1">
                    Statistik Berdasarkan Wilayah
                </h5>
                <small class="text-secondary">
                    Jumlah data sampah pada setiap wilayah
                </small>
            </div>

            <canvas id="chartWilayah" height="100"></canvas>

        </div>
    </div>
</div>

    <!-- PETA -->
    <div class="row g-4">

        <div class="col-12">

            <div class="card card-custom p-4">

                <div class="d-flex justify-content-between
                            align-items-center mb-3">

                    <div>
                        <h5 class="fw-bold mb-1">Peta Persebaran Sampah</h5>

                        <small class="text-secondary">
                            Visualisasi lokasi sampah
                        </small>
                    </div>

                    <i class="bi bi-map fs-4 text-success"></i>

                </div>

                <div class="mb-3">
    <div id="dashboardMap"
         style="height: 400px; width: 100%; border-radius: 12px; overflow: hidden;">
    </div>
</div>

<div class="text-end">
    <a href="{{ route('peta_persebaran.index') }}"
       class="btn btn-sm btn-outline-success">
        <i class="bi bi-map"></i>
        Lihat Peta Lengkap
    </a>
</div>

            </div>

        </div>

    </div>

@endsection

@section('scripts')

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>

        // =========================
        // GRAFIK DASHBOARD
        // =========================

        const ctx = document.getElementById('chartSampah');

        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                  labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
                            'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],

                  datasets: [{
                    label: 'Data Sampah',
                    data: @json($grafik_bulanan),
                    borderWidth: 1,
                    borderRadius: 5
                 }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }


// =========================
// GRAFIK JENIS SAMPAH
// =========================

const ctxJenis = document.getElementById('chartJenisSampah');

if (ctxJenis) {
    const dataJenisSampah = @json($data_jenis_sampah);

    new Chart(ctxJenis, {
        type: 'doughnut',
        data: {
            labels: dataJenisSampah.map(item => item.jenis_sampah),
            datasets: [{
                label: 'Jumlah Data',
                data: dataJenisSampah.map(item => item.total),
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

// =========================
// GRAFIK BERDASARKAN WILAYAH
// =========================

const ctxWilayah = document.getElementById('chartWilayah');

if (ctxWilayah) {
    new Chart(ctxWilayah, {
        type: 'bar',
        data: {
            labels: @json($label_wilayah),
            datasets: [{
                label: 'Jumlah Data Sampah',
                data: @json($jumlah_wilayah),
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
}

        // =========================
        // PETA DASHBOARD
        // =========================

        var dashboardMapElement = document.getElementById('dashboardMap');

        if (dashboardMapElement) {

            var dashboardMap = L.map('dashboardMap').setView([-6.200000, 106.816666], 11);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(dashboardMap);

            var dataLokasiDashboard = @json($lokasi_sampah);

            dataLokasiDashboard.forEach(function(item) {

                if (item.latitude && item.longitude) {

                    var marker = L.marker([
                        parseFloat(item.latitude),
                        parseFloat(item.longitude)
                    ]).addTo(dashboardMap);

                    marker.bindPopup(`
                        <strong>${item.nama_lokasi}</strong><br>
                        Wilayah: ${item.wilayah ? item.wilayah.nama_wilayah : '-'}<br>
                        Jenis Sampah: ${item.jenis_sampah ? item.jenis_sampah.nama_jenis : '-'}<br>
                        Volume: ${item.volume_sampah} Kg<br>
                        Alamat: ${item.alamat || '-'}
                    `);

                }

            });

            dashboardMap.invalidateSize();

        }

    </script>

@endsection