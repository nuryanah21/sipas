@extends('layouts.app')

@section('title', 'Tambah Wilayah')

@section('page_heading', 'Tambah Wilayah')

@section('content')

<div class="card card-custom p-4">

    <h4 class="fw-bold mb-4">Tambah Data Wilayah</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('wilayah.store') }}" method="POST">

        @csrf

        <div class="mb-3">

            <label class="form-label">
                Nama Wilayah <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="nama_wilayah"
                   class="form-control"
                   value="{{ old('nama_wilayah') }}"
                   placeholder="Masukkan nama wilayah"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">Kecamatan</label>

            <input type="text"
                   name="kecamatan"
                   class="form-control"
                   value="{{ old('kecamatan') }}"
                   placeholder="Masukkan nama kecamatan">

        </div>

        <div class="mb-3">

            <label class="form-label">Kelurahan</label>

            <input type="text"
                   name="kelurahan"
                   class="form-control"
                   value="{{ old('kelurahan') }}"
                   placeholder="Masukkan nama kelurahan">

        </div>

        <div class="d-flex gap-2 mt-4">

            <button type="submit" class="btn btn-success">

                <i class="bi bi-save me-2"></i>
                Simpan

            </button>

            <a href="{{ route('wilayah.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection