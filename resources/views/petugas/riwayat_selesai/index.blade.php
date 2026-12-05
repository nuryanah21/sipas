@extends('layouts.app')

@section('title', 'Riwayat Laporan Selesai')
@section('page_heading', 'Riwayat Laporan Selesai')

@section('content')
<div class="card card-custom p-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Riwayat Laporan Selesai</h4>
        <p class="text-secondary mb-0">
            Daftar laporan sampah yang telah selesai ditangani oleh Petugas.
        </p>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Pelapor</th>
                    <th>Nama Lokasi</th>
                    <th>Tanggal Laporan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporan as $data)
                <tr>
                    <td>{{ $laporan->firstItem() + $loop->index }}</td>
                    <td>{{ $data->nama_pelapor }}</td>
                    <td>{{ $data->nama_lokasi }}</td>
                    <td>{{ $data->tanggal_laporan }}</td>
                    <td>
                        <span class="badge bg-success">
                            Selesai
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('petugas.laporan_masuk.show', $data->id) }}?asal=riwayat"
                            class="btn btn-info btn-sm">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">
                        Belum ada laporan yang selesai ditangani.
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
@endsection