
@extends('layouts.app')

@section('title', 'Edit Dataset')

@section('page_heading', 'Edit Dataset')

@section('content')

<div class="card card-custom p-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Dataset</h4>

        <p class="text-secondary mb-0">
            Perbarui informasi data pengamatan sampah.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('dataset.update', $dataset->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Nama Lokasi</label>

                <input type="text"
                       name="nama_lokasi"
                       class="form-control"
                       value="{{ old('nama_lokasi', $dataset->nama_lokasi) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Wilayah</label>

                <select name="wilayah" class="form-select" required>
                    <option value="">-- Pilih Wilayah --</option>

                    @foreach($wilayah as $item)
                        <option value="{{ $item->nama_wilayah }}"
                            {{ old('wilayah', $dataset->wilayah) == $item->nama_wilayah ? 'selected' : '' }}>
                            {{ $item->nama_wilayah }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Jenis Sampah</label>

                <select name="jenis_sampah" class="form-select" required>
                    <option value="">-- Pilih Jenis Sampah --</option>

                    @foreach($jenis_sampah as $item)
                        <option value="{{ $item->nama_jenis }}"
                            {{ old('jenis_sampah', $dataset->jenis_sampah) == $item->nama_jenis ? 'selected' : '' }}>
                            {{ $item->nama_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Volume Sampah (Kg)</label>

                <input type="number"
                       name="volume_sampah"
                       class="form-control"
                       step="0.01"
                       min="0"
                       value="{{ old('volume_sampah', $dataset->volume_sampah) }}"
                       required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Latitude</label>

                <input type="number"
                       name="latitude"
                       class="form-control"
                       step="any"
                       value="{{ old('latitude', $dataset->latitude) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Longitude</label>

                <input type="number"
                       name="longitude"
                       class="form-control"
                       step="any"
                       value="{{ old('longitude', $dataset->longitude) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Pengamatan</label>

                <input type="date"
                       name="tanggal_pengamatan"
                       class="form-control"
                       value="{{ old('tanggal_pengamatan', $dataset->tanggal_pengamatan) }}"
                       required>
            </div>

        </div>

        <div class="d-flex gap-2 mt-3">

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-2"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('dataset.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
