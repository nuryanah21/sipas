@extends('layouts.app')

@section('title', 'Analisis K-Means')

@section('page_heading', 'Analisis K-Means')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card card-custom p-4">

    <h5 class="fw-bold mb-3">
        Analisis Pengelompokan Persebaran Sampah
    </h5>

    <p class="text-muted">
        Halaman ini digunakan untuk melakukan analisis pengelompokan
        lokasi sampah menggunakan algoritma K-Means.
    </p>

    <div class="row mt-4">

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Jumlah Dataset</h6>
                <h2 class="fw-bold text-primary">
                    {{ $jumlah_dataset }}
                </h2>
                <small class="text-muted">
                    Data yang tersedia dalam dataset
                </small>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Algoritma</h6>
                <h2 class="fw-bold text-success">
                    K-Means
                </h2>
                <small class="text-muted">
                    Metode pengelompokan data
                </small>
            </div>
        </div>

       <div class="col-md-4 mb-3">
    <div class="card border-0 shadow-sm p-3">
        <h6 class="text-muted">Status Analisis</h6>

        @if($analisis_terakhir)
            <h2 class="fw-bold text-success">
                Selesai
            </h2>
            <small class="text-muted">
                Analisis terakhir menggunakan
                {{ $analisis_terakhir->jumlah_cluster }} cluster
            </small>
        @else
            <h2 class="fw-bold text-warning">
                Belum Dianalisis
            </h2>
            <small class="text-muted">
                Menunggu proses clustering
            </small>
        @endif

    </div>
</div>

    </div>

    <hr class="my-4">

    <h6 class="fw-bold mb-3">Variabel Analisis</h6>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Variabel</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Latitude</td>
                    <td>Koordinat lintang lokasi sampah</td>
                </tr>

                <tr>
                    <td>Longitude</td>
                    <td>Koordinat bujur lokasi sampah</td>
                </tr>

                <tr>
                    <td>Volume Sampah</td>
                    <td>Jumlah atau volume sampah dalam kilogram</td>
                </tr>
            </tbody>
        </table>
    </div>

   @if($analisis_terakhir)
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-2"></i>

        Analisis terakhir telah berhasil dilakukan dengan
        {{ $analisis_terakhir->jumlah_cluster }} cluster,
        sebanyak {{ $analisis_terakhir->jumlah_iterasi }} iterasi,
        dan nilai SSE
        {{ number_format((float) $analisis_terakhir->nilai_sse, 6, ',', '.') }}.
    </div>
@else
    <div class="alert alert-info mt-3">
        <i class="bi bi-info-circle me-2"></i>
        Data siap untuk dianalisis menggunakan algoritma K-Means.
    </div>
@endif

    <hr class="my-4">

<h5 class="fw-bold mb-3">Konfigurasi Clustering</h5>

<p class="text-muted">
    Tentukan jumlah cluster yang akan digunakan dalam proses
    pengelompokan data persebaran sampah.
</p>

<form action="{{ route('analisis_kmeans.proses') }}" method="POST">
    @csrf

    <div class="row">

        <div class="col-md-4 mb-3">
            <label class="form-label fw-bold">
                Jumlah Cluster (K)
            </label>

            <select class="form-select" name="jumlah_cluster">
                <option value="2">2 Cluster</option>
                <option value="3" selected>3 Cluster</option>
                <option value="4">4 Cluster</option>
                <option value="5">5 Cluster</option>
            </select>

            <small class="text-muted">
                Pilih jumlah kelompok yang akan dibentuk.
            </small>
        </div>

    </div>

   <div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle me-2"></i>
    Menjalankan analisis akan menghasilkan pengelompokan
    dataset berdasarkan variabel Latitude, Longitude,
    dan Volume Sampah yang telah dinormalisasi.
</div>

    <button type="submit" class="btn btn-primary">
    <i class="bi bi-play-circle me-2"></i>
    Jalankan Analisis
</button>

</form>

</div>



@endsection