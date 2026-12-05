@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('page_heading', 'Data Pengguna')

@section('content')

<div class="card card-custom p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-bold mb-1">Data Pengguna</h4>

            <p class="text-secondary mb-0">
                Pengelolaan akun pengguna SIPAS
            </p>
        </div>

        <a href="{{ route('pengguna.create') }}"
           class="btn btn-success">

            <i class="bi bi-plus-circle me-2"></i>
            Tambah Pengguna

        </a>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">
            {{ session('error') }}
        </div>

    @endif

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($pengguna as $user)

                    <tr>

                        <td>
                            {{ $pengguna->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $user->name }}
                        </td>

                        <td>
                            {{ $user->email }}
                        </td>

                        <td>

                            @if($user->role == 'admin')

                                <span class="badge bg-danger">
                                    Admin
                                </span>

                            @elseif($user->role == 'petugas')

                                <span class="badge bg-primary">
                                    Petugas
                                </span>

                            @else

                                <span class="badge bg-success">
                                    Masyarakat
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ $user->created_at?->format('d-m-Y') }}
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('pengguna.edit', $user->id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <form action="{{ route('pengguna.destroy', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus pengguna ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="text-center text-secondary py-4">

                            Belum ada data pengguna.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $pengguna->links() }}
    </div>

</div>

@endsection
