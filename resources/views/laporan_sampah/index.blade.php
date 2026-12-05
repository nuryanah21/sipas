@extends('layouts.app')

@section('title', 'Laporan Sampah')

@section('page_heading', 'Laporan Sampah')

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold">Laporan Sampah</h3>
                <p class="text-muted">Pengelolaan laporan sampah SIPAS</p>
            </div>

            <a href="{{ route('laporan_sampah.create') }}"
               class="btn btn-success">
                <i class="bi bi-plus-circle"></i>
                Tambah Laporan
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
                        <tr>
    <th>No</th>
    <th>Nama Pelapor</th>
    <th>Nama Lokasi</th>
    <th>Tanggal Laporan</th>
    <th>Foto</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
                    </tr>
                </thead>

                <tbody>

                    @forelse($laporan as $item)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $item->nama_pelapor }}</td>

                            <td>{{ $item->nama_lokasi }}</td>

                            <td>
                                {{ $item->tanggal_laporan }}
                            </td>

                            <td>
    @if($item->foto)
        <img src="{{ asset('storage/' . $item->foto) }}"
             alt="Foto Sampah"
             width="100"
             class="img-thumbnail">
    @else
        <span class="text-muted">Tidak ada foto</span>
    @endif
</td>

                            <td>
                                @if($item->status == 'Menunggu')
                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>
                                @elseif($item->status == 'Diverifikasi')
                                    <span class="badge bg-info">
                                        Diverifikasi
                                    </span>
                                @elseif($item->status == 'Ditangani')
                                    <span class="badge bg-primary">
                                        Ditangani
                                    </span>
                                @elseif($item->status == 'Selesai')
                                    <span class="badge bg-success">
                                        Selesai
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('laporan_sampah.show', $item->id) }}"
   class="btn btn-info btn-sm text-white">
    <i class="bi bi-eye"></i>
</a>

                                <a href="{{ route('laporan_sampah.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('laporan_sampah.destroy', $item->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                </form>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada laporan sampah.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $laporan->links() }}
        </div>

    </div>
</div>

@endsection