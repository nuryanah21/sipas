@extends('layouts.app')

@section('title', 'Data Dataset')

@section('page_heading', 'Data Dataset')

@section('content')

<div class="card card-custom p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-bold mb-1">Data Dataset</h4>

            <p class="text-secondary mb-0">
                Pengelolaan dataset untuk analisis persebaran sampah SIPAS
            </p>
        </div>

        <div class="d-flex gap-2">

    <a href="{{ route('dataset.import') }}"
       class="btn btn-primary">

        <i class="bi bi-upload me-2"></i>
        Import CSV

    </a>

    <a href="{{ route('dataset.create') }}"
       class="btn btn-success">

        <i class="bi bi-plus-circle me-2"></i>
        Tambah Dataset

    </a>

</div>

    </div>

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-light">

                <tr>
                    <th>No</th>
                    <th>Nama Lokasi</th>
                    <th>Wilayah</th>
                    <th>Jenis Sampah</th>
                    <th>Latitude</th>
                    <th>Longitude</th>
                    <th>Volume (Kg)</th>
                    <th>Tanggal Pengamatan</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($dataset as $data)

                    <tr>

                        <td>
                            {{ $dataset->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $data->nama_lokasi }}
                        </td>

                        <td>
                            {{ $data->wilayah }}
                        </td>

                        <td>
                            {{ $data->jenis_sampah }}
                        </td>

                        <td>
                            {{ $data->latitude ?? '-' }}
                        </td>

                        <td>
                            {{ $data->longitude ?? '-' }}
                        </td>

                        <td>
                            {{ $data->volume_sampah }}
                        </td>

                        <td>
                            {{ $data->tanggal_pengamatan }}
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('dataset.show', $data->id) }}"
                                   class="btn btn-info btn-sm text-white">

                                    <i class="bi bi-eye"></i>

                                </a>

                                <a href="{{ route('dataset.edit', $data->id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil"></i>

                                </a>

                                <form action="{{ route('dataset.destroy', $data->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data dataset ini?')">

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

                        <td colspan="9"
                            class="text-center text-secondary py-4">

                            Belum ada data dataset.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $dataset->links() }}
    </div>

</div>

@endsection