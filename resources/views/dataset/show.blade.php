
@extends('layouts.app')

@section('title', 'Detail Dataset')

@section('page_heading', 'Detail Dataset')

@section('content')

<div class="card card-custom p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-bold mb-1">Detail Dataset</h4>

            <p class="text-secondary mb-0">
                Informasi lengkap data pengamatan sampah.
            </p>
        </div>

        <a href="{{ route('dataset.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali
        </a>

    </div>

    <div class="row">

        <div class="col-md-6 mb-3">
            <label class="text-secondary">Nama Lokasi</label>
            <div class="fw-semibold">
                {{ $dataset->nama_lokasi }}
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-secondary">Wilayah</label>
            <div class="fw-semibold">
                {{ $dataset->wilayah }}
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-secondary">Jenis Sampah</label>
            <div class="fw-semibold">
                {{ $dataset->jenis_sampah }}
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-secondary">Volume Sampah</label>
            <div class="fw-semibold">
                {{ $dataset->volume_sampah }} Kg
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-secondary">Latitude</label>
            <div class="fw-semibold">
                {{ $dataset->latitude ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-secondary">Longitude</label>
            <div class="fw-semibold">
                {{ $dataset->longitude ?? '-' }}
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <label class="text-secondary">Tanggal Pengamatan</label>
            <div class="fw-semibold">
                {{ $dataset->tanggal_pengamatan }}
            </div>
        </div>

    </div>

    <hr>

    <div class="d-flex gap-2">

        <a href="{{ route('dataset.edit', $dataset->id) }}"
           class="btn btn-warning">

            <i class="bi bi-pencil me-2"></i>
            Edit Dataset

        </a>

    </div>

</div>

@endsection
