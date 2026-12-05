@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('page_heading', 'Edit Pengguna')

@section('content')

<div class="card card-custom p-4">

    <h4 class="fw-bold mb-4">Edit Data Pengguna</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengguna.update', $pengguna->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">

            <label class="form-label">
                Nama Lengkap <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="name"
                   class="form-control"
                   value="{{ old('name', $pengguna->name) }}"
                   placeholder="Masukkan nama lengkap"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Email <span class="text-danger">*</span>
            </label>

            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ old('email', $pengguna->email) }}"
                   placeholder="Masukkan alamat email"
                   required>

        </div>

        <div class="mb-3">

            <label class="form-label">Password Baru</label>

            <input type="password"
                   name="password"
                   class="form-control"
                   placeholder="Kosongkan jika tidak ingin mengganti password"
                   autocomplete="new-password">

            <small class="text-secondary">
                Isi minimal 8 karakter jika ingin mengganti password.
            </small>

        </div>

        <div class="mb-3">

            <label class="form-label">
                Role Pengguna <span class="text-danger">*</span>
            </label>

            <select name="role" class="form-select" required>

                <option value="">-- Pilih Role --</option>

                <option value="admin"
                    {{ old('role', $pengguna->role) == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>

                <option value="petugas"
                    {{ old('role', $pengguna->role) == 'petugas' ? 'selected' : '' }}>
                    Petugas
                </option>

                <option value="masyarakat"
                    {{ old('role', $pengguna->role) == 'masyarakat' ? 'selected' : '' }}>
                    Masyarakat
                </option>

            </select>

        </div>

        <div class="d-flex gap-2 mt-4">

            <button type="submit" class="btn btn-success">

                <i class="bi bi-save me-2"></i>
                Update

            </button>

            <a href="{{ route('pengguna.index') }}"
               class="btn btn-secondary">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection
