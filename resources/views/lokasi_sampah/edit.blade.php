@extends('layouts.app')

@section('title', 'Edit Lokasi Sampah')

@section('page_heading', 'Edit Lokasi Sampah')

@section('content')

<div class="card">
    <div class="card-body">

        <h3 class="fw-bold mb-4">Edit Lokasi Sampah</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('lokasi_sampah.update', $lokasi_sampah->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Lokasi</label>
                <input type="text"
                       name="nama_lokasi"
                       class="form-control"
                       value="{{ old('nama_lokasi', $lokasi_sampah->nama_lokasi) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Wilayah</label>
                <select name="wilayah_id" class="form-select" required>
                    @foreach($wilayah as $item)
                        <option value="{{ $item->id }}"
                            {{ old('wilayah_id', $lokasi_sampah->wilayah_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_wilayah }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Sampah</label>
                <select name="jenis_sampah_id" class="form-select" required>
                    @foreach($jenis_sampah as $item)
                        <option value="{{ $item->id }}"
                            {{ old('jenis_sampah_id', $lokasi_sampah->jenis_sampah_id) == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_jenis }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat"
                          class="form-control"
                          rows="3">{{ old('alamat', $lokasi_sampah->alamat) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Latitude</label>
                    <input type="number"
                           step="any"
                           name="latitude"
                           class="form-control"
                           value="{{ old('latitude', $lokasi_sampah->latitude) }}"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Longitude</label>
                    <input type="number"
                           step="any"
                           name="longitude"
                           class="form-control"
                           value="{{ old('longitude', $lokasi_sampah->longitude) }}"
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
                       value="{{ old('volume_sampah', $lokasi_sampah->volume_sampah) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pengamatan</label>
                <input type="date"
                       name="tanggal_pengamatan"
                       class="form-control"
                       value="{{ old('tanggal_pengamatan', $lokasi_sampah->tanggal_pengamatan) }}"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan"
                          class="form-control"
                          rows="3">{{ old('keterangan', $lokasi_sampah->keterangan) }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i>
                Update
            </button>

            <a href="{{ route('lokasi_sampah.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection