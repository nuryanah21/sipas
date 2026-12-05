@extends('layouts.app')

@section('title', 'Data Lokasi Sampah')

@section('page_heading', 'Data Lokasi Sampah')

@section('content')

<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Data Lokasi Sampah</h3>
                <p class="text-muted">Pengelolaan lokasi persebaran sampah SIPAS</p>
            </div>

            <a href="{{ route('lokasi_sampah.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle"></i>
                Tambah Lokasi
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
                        <th>Nama Lokasi</th>
                        <th>Wilayah</th>
                        <th>Jenis Sampah</th>
                        <th>Volume (Kg)</th>
                        <th>Tanggal Pengamatan</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($lokasi_sampah as $item)
                        <tr>
                            <td>{{ $lokasi_sampah->firstItem() + $loop->index }}</td>
                            <td>{{ $item->nama_lokasi }}</td>
                            <td>{{ $item->wilayah->nama_wilayah ?? '-' }}</td>
                            <td>{{ $item->jenisSampah->nama_jenis ?? '-' }}</td>
                            <td>{{ $item->volume_sampah }}</td>
                            <td>{{ $item->tanggal_pengamatan }}</td>
                            <td>
                                <a href="{{ route('lokasi_sampah.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('lokasi_sampah.destroy', $item->id) }}"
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
                            <td colspan="7" class="text-center">
                                Belum ada data lokasi sampah.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $lokasi_sampah->links() }}

    </div>
</div>

@endsection