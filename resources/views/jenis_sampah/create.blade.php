@extends('layouts.app')

@section('title', 'Tambah Jenis Sampah')

@section('page_heading', 'Tambah Jenis Sampah')

@section('content')

<div class="card">
    <div class="card-body">

        <h3 class="fw-bold mb-4">Tambah Jenis Sampah</h3>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('jenis_sampah.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Jenis Sampah</label>

                <input type="text"
                       name="nama_jenis"
                       class="form-control"
                       value="{{ old('nama_jenis') }}"
                       placeholder="Contoh: Sampah Organik"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>

                <textarea name="deskripsi"
                          class="form-control"
                          rows="4"
                          placeholder="Masukkan deskripsi jenis sampah">{{ old('deskripsi') }}</textarea>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save"></i>
                Simpan
            </button>

            <a href="{{ route('jenis_sampah.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@endsection