
@extends('layouts.app')

@section('title', 'Laporan Masuk')

@section('page_heading', 'Laporan Masuk')

@section('content')

<div class="card card-custom p-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Laporan Masuk</h4>
        <p class="text-secondary mb-0">
            Daftar laporan sampah yang dikirimkan oleh masyarakat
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
                        <td>
                            {{ $laporan->firstItem() + $loop->index }}
                        </td>

                        <td>{{ $data->nama_pelapor }}</td>

                        <td>{{ $data->nama_lokasi }}</td>

                        <td>
                            {{ $data->tanggal_laporan }}
                        </td>

                        <td>
                            @if($data->status == 'Menunggu')
                                <span class="badge bg-warning text-dark">
                                    Menunggu
                                </span>
                            @elseif($data->status == 'Diverifikasi')
                                <span class="badge bg-info text-dark">
                                    Diverifikasi
                                </span>
                            @elseif($data->status == 'Ditangani')
                                <span class="badge bg-primary">
                                    Ditangani
                                </span>
                            @elseif($data->status == 'Selesai')
                                <span class="badge bg-success">
                                    Selesai
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ $data->status }}
                                </span>
                            @endif
                        </td>

                        <td>
                           <a href="{{ route('petugas.laporan_masuk.show', $data->id) }}" class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            class="text-center text-secondary py-4">
                            Belum ada laporan masuk.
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
