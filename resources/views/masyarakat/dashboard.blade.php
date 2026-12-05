@extends('layouts.app')

@section('title', 'Dashboard Masyarakat')

@section('page_heading', 'Dashboard Masyarakat')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold">Dashboard Masyarakat</h4>
    <p class="text-secondary">
        Selamat datang di SIPAS. Anda dapat melaporkan lokasi
        sampah dan memantau status laporan Anda.
    </p>
</div>

<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <small class="text-secondary">Laporan Saya</small>
            <h3 class="fw-bold mt-2">{{ $total_laporan }}</h3>
            <small class="text-secondary">
                Total laporan yang dibuat
            </small>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <small class="text-secondary">Menunggu Verifikasi</small>
            <h3 class="fw-bold mt-2">{{ $menunggu }}</h3>
            <small class="text-secondary">
                Laporan belum diperiksa
            </small>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="card stat-card p-3">
            <small class="text-secondary">Laporan Selesai</small>
            <h3 class="fw-bold mt-2">{{ $selesai }}</h3>
            <small class="text-secondary">
                Laporan telah ditangani
            </small>
        </div>
    </div>

</div>

<div class="card card-custom p-4">
    <h5 class="fw-bold mb-3">Layanan Masyarakat</h5>
    <p class="text-secondary">
        Melalui sistem SIPAS, masyarakat dapat melaporkan
        lokasi pembuangan sampah, memberikan informasi
        kondisi lokasi, dan memantau status penanganan.
    </p>
</div>

@endsection
