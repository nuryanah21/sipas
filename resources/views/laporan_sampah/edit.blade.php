
@extends('layouts.app')

@section('title', 'Edit Laporan Sampah')
@section('page_heading', 'Edit Laporan Sampah')

@section('content')

<div class="card card-custom p-4">

    <h4 class="fw-bold mb-4">Edit Laporan Sampah</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('laporan_sampah.update', $laporan_sampah->id) }}"
          method="POST"
          enctype="multipart/form-data"
          id="formEditLaporan">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Pelapor</label>
            <input type="text"
                   name="nama_pelapor"
                   class="form-control"
                   value="{{ old('nama_pelapor', $laporan_sampah->nama_pelapor) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Lokasi</label>
            <input type="text"
                   name="nama_lokasi"
                   class="form-control"
                   value="{{ old('nama_lokasi', $laporan_sampah->nama_lokasi) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Lokasi</label>

            <textarea name="alamat"
                      id="alamat"
                      class="form-control"
                      rows="3"
                      required>{{ old('alamat', $laporan_sampah->alamat) }}</textarea>
        </div>

        <div class="mb-3">
            <button type="button"
                    class="btn btn-primary"
                    id="btnCariLokasi">

                <i class="bi bi-search me-1"></i>
                Cari Lokasi pada Peta
            </button>

            <div id="pesanLokasi" class="mt-2"></div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Pratinjau Lokasi</label>

            <div id="mapLokasi"
                 style="height:350px; width:100%; border-radius:10px;">
            </div>

            <small class="text-secondary">
                Pastikan titik lokasi sudah sesuai dengan alamat laporan.
            </small>
        </div>

        {{-- Koordinat otomatis --}}
        <input type="hidden"
               name="latitude"
               id="latitude"
               value="{{ old('latitude', $laporan_sampah->latitude) }}">

        <input type="hidden"
               name="longitude"
               id="longitude"
               value="{{ old('longitude', $laporan_sampah->longitude) }}">

        <div class="mb-3">
            <label class="form-label">Deskripsi Sampah</label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="3"
                      required>{{ old('deskripsi', $laporan_sampah->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Sampah Saat Ini</label>

            @if($laporan_sampah->foto)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $laporan_sampah->foto) }}"
                         class="img-thumbnail"
                         style="max-width:250px;">
                </div>
            @else
                <p class="text-muted">Belum ada foto.</p>
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Ganti Foto Sampah</label>

            <input type="file"
                   name="foto"
                   class="form-control"
                   accept=".jpg,.jpeg,.png">

            <small class="text-secondary">
                Format JPG, JPEG, PNG. Maksimal 2 MB.
                Kosongkan jika tidak ingin mengganti foto.
            </small>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Laporan</label>

            <input type="date"
                   name="tanggal_laporan"
                   class="form-control"
                   value="{{ old('tanggal_laporan', $laporan_sampah->tanggal_laporan) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Status Laporan</label>

            <select name="status" class="form-select" required>
                @foreach(['Menunggu', 'Diverifikasi', 'Ditangani', 'Selesai'] as $status)
                    <option value="{{ $status }}"
                        {{ old('status', $laporan_sampah->status) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="d-flex gap-2 mt-4">

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>

            <a href="{{ route('laporan_sampah.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection

@section('scripts')

<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const latitude = document.getElementById('latitude');
    const longitude = document.getElementById('longitude');
    const alamat = document.getElementById('alamat');
    const pesan = document.getElementById('pesanLokasi');
    const tombol = document.getElementById('btnCariLokasi');

    const latAwal = parseFloat(latitude.value);
    const lonAwal = parseFloat(longitude.value);

    const lokasiValid =
        latitude.value !== '' &&
        longitude.value !== '' &&
        Number.isFinite(latAwal) &&
        Number.isFinite(lonAwal);

    const posisiAwal = lokasiValid
        ? [latAwal, lonAwal]
        : [-6.200000, 106.816666];

    const map = L.map('mapLokasi').setView(
        posisiAwal,
        lokasiValid ? 16 : 11
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    // Menampilkan koordinat lama
    if (lokasiValid) {
        marker = L.marker(posisiAwal).addTo(map);
        marker.bindPopup('Lokasi laporan saat ini').openPopup();
    }

    // Mencari lokasi berdasarkan alamat
    tombol.addEventListener('click', async function () {

        const alamatInput = alamat.value.trim();

        if (!alamatInput) {
            pesan.innerHTML = `
                <div class="alert alert-warning">
                    Masukkan alamat terlebih dahulu.
                </div>
            `;
            return;
        }

        tombol.disabled = true;
        tombol.innerHTML = 'Sedang mencari lokasi...';
        pesan.innerHTML = '';

        try {

            const query = alamatInput + ', Indonesia';

            const url =
                'https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&countrycodes=id&q='
                + encodeURIComponent(query);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Layanan peta tidak dapat dihubungi.');
            }

            const data = await response.json();

            if (data.length === 0) {
                latitude.value = '';
                longitude.value = '';

                if (marker) {
                    map.removeLayer(marker);
                    marker = null;
                }

                pesan.innerHTML = `
                    <div class="alert alert-warning">
                        Lokasi tidak ditemukan.
                        Silakan periksa kembali alamat.
                    </div>
                `;
                return;
            }

            const lokasi = data[0];

            const lat = parseFloat(lokasi.lat);
            const lon = parseFloat(lokasi.lon);

            latitude.value = lat;
            longitude.value = lon;

            if (marker) {
                map.removeLayer(marker);
            }

            marker = L.marker([lat, lon]).addTo(map);

            marker.bindPopup('Lokasi laporan yang baru').openPopup();

            map.setView([lat, lon], 17);

            pesan.innerHTML = `
                <div class="alert alert-success">
                    <i class="bi bi-check-circle me-1"></i>
                    Lokasi berhasil ditemukan!
                    <br>
                    <small>${lokasi.display_name}</small>
                </div>
            `;

        } catch (error) {

            pesan.innerHTML = `
                <div class="alert alert-danger">
                    Gagal mencari lokasi.
                    Periksa koneksi internet dan coba kembali.
                </div>
            `;

            console.error(error);

        } finally {

            tombol.disabled = false;

            tombol.innerHTML = `
                <i class="bi bi-search me-1"></i>
                Cari Lokasi pada Peta
            `;
        }
    });

    // Jika alamat berubah, koordinat harus dicari ulang
    alamat.addEventListener('input', function () {

        latitude.value = '';
        longitude.value = '';

        if (marker) {
            map.removeLayer(marker);
            marker = null;
        }

        pesan.innerHTML = '';
    });

    // Validasi sebelum menyimpan
    document.getElementById('formEditLaporan')
        .addEventListener('submit', function (event) {

            if (!latitude.value || !longitude.value) {
                event.preventDefault();

                pesan.innerHTML = `
                    <div class="alert alert-warning">
                        Silakan cari lokasi pada peta terlebih dahulu
                        sebelum menyimpan perubahan.
                    </div>
                `;

                tombol.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }
        });

});
</script>

@endsection
