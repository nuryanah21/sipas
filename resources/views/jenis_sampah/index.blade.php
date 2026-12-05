@extends('layouts.app')

@section('title', 'Data Jenis Sampah')

@section('page_heading', 'Data Jenis Sampah')

@section('content')

<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Data Jenis Sampah</h3>
                <p class="text-muted">Pengelolaan jenis sampah SIPAS</p>
            </div>

            <a href="{{ route('jenis_sampah.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i>
                Tambah Jenis Sampah
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Jenis</th>
                        <th>Deskripsi</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jenis_sampah as $item)
                        <tr>
                            <td>{{ $jenis_sampah->firstItem() + $loop->index }}</td>
                            <td>{{ $item->nama_jenis }}</td>
                            <td>{{ $item->deskripsi ?? '-' }}</td>
                            <td>
                                <a href="{{ route('jenis_sampah.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('jenis_sampah.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada data jenis sampah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $jenis_sampah->links() }}

    </div>
</div>

@endsection