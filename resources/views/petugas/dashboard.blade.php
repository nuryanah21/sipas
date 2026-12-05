
@extends('layouts.app')

@section('title', 'Dashboard Petugas')
@section('page_heading', 'Dashboard Petugas')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Dashboard Petugas</h4>

    <p class="text-secondary">
        Selamat datang di Sistem Informasi Analisis Penyebaran Sampah.
        Kelola dan verifikasi laporan sampah masyarakat.
    </p>
</div>

{{-- Statistik Laporan --}}
<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <small class="text-secondary">Total Laporan</small>
            <h3 class="fw-bold mt-2">{{ $total_laporan }}</h3>
            <small class="text-secondary">Seluruh laporan masyarakat</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <small class="text-secondary">Menunggu</small>
            <h3 class="fw-bold mt-2">{{ $menunggu }}</h3>
            <small class="text-secondary">Menunggu verifikasi</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <small class="text-secondary">Diverifikasi</small>
            <h3 class="fw-bold mt-2">{{ $diverifikasi }}</h3>
            <small class="text-secondary">Siap ditangani</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <small class="text-secondary">Ditangani</small>
            <h3 class="fw-bold mt-2">{{ $ditangani }}</h3>
            <small class="text-secondary">Sedang dalam proses</small>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <small class="text-secondary">Selesai</small>
            <h3 class="fw-bold mt-2">{{ $selesai }}</h3>
            <small class="text-secondary">Berhasil diselesaikan</small>
        </div>
    </div>

</div>


{{-- Grafik Laporan Berdasarkan Status --}}
<div class="card card-custom p-4 mb-4">

    <h5 class="fw-bold mb-3">Grafik Laporan Berdasarkan Status</h5>

    <div style="height: 280px;">
        <canvas id="grafikLaporan"></canvas>
    </div>

</div>

{{-- Laporan Terbaru --}}
<div class="card card-custom p-4 mb-4">

    <h5 class="fw-bold mb-3">Laporan Terbaru</h5>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pelapor</th>
                    <th>Nama Lokasi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporan_terbaru as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->nama_pelapor }}</td>
                    <td>{{ $data->nama_lokasi }}</td>
                    <td>{{ $data->tanggal_laporan }}</td>
                    <td>
                        @if($data->status === 'Menunggu')
                            <span class="badge bg-secondary">Menunggu</span>
                        @elseif($data->status === 'Diverifikasi')
                            <span class="badge bg-info text-dark">Diverifikasi</span>
                        @elseif($data->status === 'Ditangani')
                            <span class="badge bg-warning text-dark">Ditangani</span>
                        @else
                            <span class="badge bg-success">Selesai</span>
                        @endif
                    </td>
                     <td>
                        <a href="{{ route('petugas.laporan_masuk.show', ['laporan_sampah' => $data->id, 'asal' => 'dashboard']) }}"
                            class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">
                        Belum ada laporan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

{{-- Tugas Petugas --}}
<div class="card card-custom p-4">

    <h5 class="fw-bold mb-3">Tugas Petugas</h5>

    <ul class="text-secondary">
        <li>Memeriksa laporan sampah masyarakat.</li>
        <li>Memverifikasi kebenaran laporan.</li>
        <li>Mencatat proses penanganan laporan.</li>
        <li>Memperbarui status laporan.</li>
        <li>Melihat lokasi laporan pada peta.</li>
    </ul>

</div>

@endsection


@section('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('grafikLaporan');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: [
                'Menunggu',
                'Diverifikasi',
                'Ditangani',
                'Selesai'
            ],

            datasets: [{
                label: 'Jumlah Laporan',
                data: [
                    {{ $menunggu }},
                    {{ $diverifikasi }},
                    {{ $ditangani }},
                    {{ $selesai }}
                ],
                backgroundColor: [
                    '#6c757d',
                    '#0dcaf0',
                    '#ffc107',
                    '#198754'
                ],
                borderRadius: 6
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    },
                    title: {
                        display: true,
                        text: 'Jumlah Laporan'
                    }
                },

                x: {
                    title: {
                        display: true,
                        text: 'Status Laporan'
                    }
                }
            }
        }
    });
</script>

@endsection

