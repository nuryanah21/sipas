
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('page_heading', 'Profil Saya')

@section('content')

<div class="card card-custom p-4">

    <h4 class="fw-bold mb-4">Informasi Profil</h4>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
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

    <form action="{{ route('profil.update') }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $pengguna->name) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $pengguna->email) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Role Pengguna</label>

            <input type="text"
                   class="form-control"
                   value="{{ ucfirst($pengguna->role) }}"
                   readonly>
        </div>

        <hr>

        <h5 class="fw-bold mb-3">Ganti Password</h5>

        <div class="mb-3">
            <label class="form-label">Password Baru</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Kosongkan jika tidak ingin mengganti password"
                   autocomplete="new-password">
        </div>

        <div class="mb-3">
            <label class="form-label">Konfirmasi Password Baru</label>

            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="Ulangi password baru"
                   autocomplete="new-password">
        </div>

        <div class="d-flex gap-2 mt-4">

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-2"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
