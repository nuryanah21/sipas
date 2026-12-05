@extends('layouts.app')

@section('title', 'Penanganan Laporan')
@section('page_heading', 'Penanganan Laporan')

@section('content')
<div class="card card-custom p-4">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Penanganan Laporan</h4>
        <p class="text-secondary mb-0">
            Daftar laporan sampah yang telah diverifikasi dan sedang ditangani.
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
                        @if($data->status === 'Diverifikasi')
                            <span class="badge bg-info text-dark">Diverifikasi</span>
                        @else
                            <span class="badge bg-warning text-dark">Ditangani</span>
                        @endif
                    </td>

                    <td>
    <div class="d-flex gap-2">
       <a href="{{ route('petugas.laporan_masuk.show', $data->id) }}?asal=penanganan"
            class="btn btn-info btn-sm">
            <i class="bi bi-eye"></i> Detail
       </a>

        <form action="{{ route('petugas.penanganan.update', $data->id) }}"
              method="POST"
              class="d-inline">
            @csrf
            @method('PUT')

            @if($data->status === 'Diverifikasi')
                <input type="hidden" name="status" value="Ditangani">

                <button type="submit"
                        class="btn btn-warning btn-sm"
                        onclick="return confirm('Mulai menangani laporan ini?')">
                    <i class="bi bi-tools"></i> Proses
                </button>
            @elseif($data->status === 'Ditangani')
                <input type="hidden" name="status" value="Selesai">

                <button type="submit"
                        class="btn btn-success btn-sm"
                        onclick="return confirm('Tandai laporan ini sudah selesai?')">
                    <i class="bi bi-check-circle"></i> Selesai
                </button>
            @endif
        </form>
    </div>
</td>
                </tr>

                @empty
                <tr>
                    <td colspan="6" class="text-center text-secondary py-4">
                        Belum ada laporan yang perlu ditangani.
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