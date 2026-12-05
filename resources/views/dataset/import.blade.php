
@extends('layouts.app')

@section('title', 'Import Dataset')

@section('page_heading', 'Import Dataset')

@section('content')

<div class="card card-custom p-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Import Dataset CSV</h4>

        <p class="text-secondary mb-0">
            Unggah file CSV untuk memasukkan dataset secara massal.
        </p>
    </div>

    @if(session('error'))

        <div class="alert alert-danger">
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

    <div class="alert alert-info">

        <strong>Format file CSV:</strong>

        <p class="mb-2">
            File harus memiliki kolom dengan urutan berikut:
        </p>

        <code>
            nama_lokasi, wilayah, jenis_sampah, latitude, longitude, volume_sampah, tanggal_pengamatan
        </code>

    </div>

    <div class="mb-4">

    <a href="{{ asset('template_dataset.csv') }}"
       class="btn btn-success"
       download>

        <i class="bi bi-download me-2"></i>
        Download Template CSV

    </a>

</div>

    <form action="{{ route('dataset.import.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="mb-4">

            <label class="form-label fw-semibold">
                Pilih File CSV
            </label>

            <input type="file"
                   name="file"
                   class="form-control"
                   accept=".csv"
                   required>

            <small class="text-secondary">
                Format CSV, maksimal 5 MB.
            </small>

        </div>

        <div class="d-flex gap-2">

            <button type="submit" class="btn btn-primary">

                <i class="bi bi-upload me-2"></i>
                Import Dataset

            </button>

            <a href="{{ route('dataset.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection
