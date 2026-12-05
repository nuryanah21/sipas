@extends('layouts.app')

@section('title', 'Data Wilayah')

@section('page_heading', 'Data Wilayah')

@section('content')

<div class="card card-custom p-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h4 class="fw-bold mb-1">Data Wilayah</h4>

            <p class="text-secondary mb-0">
                Pengelolaan data wilayah SIPAS
            </p>
        </div>

        <a href="{{ route('wilayah.create') }}"
           class="btn btn-success">

            <i class="bi bi-plus-circle me-2"></i>
            Tambah Wilayah

        </a>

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
                    <th>Nama Wilayah</th>
                    <th>Kecamatan</th>
                    <th>Kelurahan</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody>

                @forelse($wilayah as $data)

                    <tr>

                        <td>
                            {{ $wilayah->firstItem() + $loop->index }}
                        </td>

                        <td>
                            {{ $data->nama_wilayah }}
                        </td>

                        <td>
                            {{ $data->kecamatan ?? '-' }}
                        </td>

                        <td>
                            {{ $data->kelurahan ?? '-' }}
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('wilayah.edit', $data->id) }}"
                                   class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form action="{{ route('wilayah.destroy', $data->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data wilayah ini?')">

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

                        <td colspan="5"
                            class="text-center text-secondary py-4">

                            Belum ada data wilayah.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $wilayah->links() }}
    </div>

</div>

@endsection