@extends('layouts.app')

@section('title', 'Detail Laporan Sampah')

@section('page_heading', 'Detail Laporan Sampah')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h2 class="fw-bold mb-0">Detail Laporan Sampah</h2>

    <div class="d-flex align-items-center gap-2">
        @if(auth()->user()->role === 'petugas' && $laporan_sampah->status === 'Menunggu')
            <form action="{{ route('petugas.laporan_masuk.verifikasi', $laporan_sampah->id) }}"
                  method="POST"
                  class="m-0">
                @csrf
                <button type="submit"
                        class="btn btn-success"
                        onclick="return confirm('Apakah Anda yakin ingin memverifikasi laporan ini?')">
                    <i class="bi bi-check-circle"></i> Verifikasi Laporan
                </button>
            </form>
        @endif

       <a href="{{ auth()->user()->role === 'masyarakat'
    ? route('laporan_sampah.saya')
    : (auth()->user()->role === 'petugas'
        ? (request('asal') === 'dashboard'
            ? route('dashboard')
            : (request('asal') === 'riwayat'
                ? route('petugas.riwayat_selesai')
                : (request('asal') === 'penanganan'
                    ? route('petugas.penanganan')
                    : route('petugas.laporan_masuk'))))
        : route('laporan_sampah.index')) }}"
   class="btn btn-secondary">
    <i class="bi bi-arrow-left"></i> Kembali
</a>
    </div>
</div>

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="fw-bold">Nama Pelapor</label>
                <p>{{ $laporan_sampah->nama_pelapor }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <label class="fw-bold">Nama Lokasi</label>
                <p>{{ $laporan_sampah->nama_lokasi }}</p>
            </div>

            <div class="col-md-12 mb-3">
                <label class="fw-bold">Alamat Lokasi</label>
                <p>{{ $laporan_sampah->alamat }}</p>
            </div>

            <div class="col-md-12 mb-3">
                <label class="fw-bold">Deskripsi Sampah</label>
                <p>{{ $laporan_sampah->deskripsi ?? '-' }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <label class="fw-bold">Tanggal Laporan</label>
                <p>{{ $laporan_sampah->tanggal_laporan }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <label class="fw-bold">Status</label>
                <p>
                    <span class="badge bg-warning text-dark">
                        {{ $laporan_sampah->status }}
                    </span>
                </p>
            </div>

            <div class="col-md-6 mb-3">
                <label class="fw-bold">Latitude</label>
                <p>{{ $laporan_sampah->latitude ?? '-' }}</p>
            </div>

            <div class="col-md-6 mb-3">
                <label class="fw-bold">Longitude</label>
                <p>{{ $laporan_sampah->longitude ?? '-' }}</p>
            </div>

            <div class="col-md-12 mb-3">
                <label class="fw-bold">Foto Sampah</label>

                @if($laporan_sampah->foto)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $laporan_sampah->foto) }}"
                             class="img-thumbnail"
                             style="max-width: 400px;">
                    </div>
                @else
                    <p class="text-muted">Tidak ada foto.</p>
                @endif
            </div>

        </div>

    </div>
</div>

@endsection