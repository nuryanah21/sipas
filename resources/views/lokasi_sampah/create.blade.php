@extends('layouts.app')

@section('title', 'Tambah Lokasi Sampah')

@section('page_heading', 'Tambah Lokasi Sampah')

@section('content')

<div class="card">
    <div class="card-body">

        <h3 class="fw-bold mb-4">Tambah Lokasi Sampah</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('lokasi_sampah.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lokasi</label>
                <input type="text"
                       name="nama_lokasi"
                       class="form-control"
                       value="{{ old('nama_lokasi') }}"
                       placeholder="Masukkan nama lokasi"
                       required>
            </div>

            <div class="mb-3">
    <label class="form-label">Wilayah / Kecamatan / Kelurahan</label>

    <select name="wilayah_id" class="form-select" required>
        <option value="">-- Pilih Wilayah --</option>

        @foreach($wilayah as $item)
            <option value="{{ $item->id }}"
                {{ old('wilayah_id') == $item->id ? 'selected' : '' }}>

                {{ $item->nama_wilayah }}
                - {{ $item->kecamatan }}
                - {{ $item->kelurahan }}

            </option>
        @endforeach
    </select>
</div>

            <div class="mb-3">
                <label class="form-label">Jenis Sampah</label>
                <select name="jenis_sampah_id" class="form-select" required>
                    <option value="">-- Pilih Jenis Sampah --</option>

                    @foreach($jenis_sampah as $item)
                        <option value="{{ $item->id }}"
                            {{ old('jenis_sampah_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3">{{ old('alamat') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Latitude</label>
                    <input type="number"
                           step="any"
                           name="latitude"
                           class="form-control"
                           value="{{ old('latitude') }}"
                           placeholder="-6.2000000"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Longitude</label>
                    <input type="number"
                           step="any"
                           name="longitude"
                           class="form-control"
                           value="{{ old('longitude') }}"
                           placeholder="106.8166667"
                           required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Volume Sampah (Kg)</label>
                <input type="number"
                       step="0.01"
                       min="0"
                       name="volume_sampah"
                       class="form-control"
                       value="{{ old('volume_sampah', 0) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pengamatan</label>
                <input type="date"
                       name="tanggal_pengamatan"
                       class="form-control"
                       value="{{ old('tanggal_pengamatan') }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan"
                          class="form-control"
                          rows="3">{{ old('keterangan') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i>
                Simpan
            </button>

            <a href="{{ route('lokasi_sampah.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection