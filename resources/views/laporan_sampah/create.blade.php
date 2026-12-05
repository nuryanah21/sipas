
@extends('layouts.app')

@section('title', 'Buat Laporan Sampah')
@section('page_heading', 'Buat Laporan')

@section('content')

<div class="card card-custom p-4">

    <h4 class="fw-bold mb-4">Formulir Laporan Sampah</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('laporan_sampah.store') }}"
          method="POST"
          enctype="multipart/form-data"
          id="formLaporan">

        @csrf

        <div class="mb-3">
            <label class="form-label">Nama Pelapor <span class="text-danger">*</span></label>
            <input type="text"
                   name="nama_pelapor"
                   class="form-control"
                   value="{{ old('nama_pelapor', auth()->user()->name) }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
            <input type="text"
                   name="nama_lokasi"
                   class="form-control"
                   value="{{ old('nama_lokasi') }}"
                   placeholder="Contoh: Area Pasar"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Lokasi <span class="text-danger">*</span></label>

            <textarea name="alamat"
                      id="alamat"
                      class="form-control"
                      rows="3"
                      placeholder="Masukkan alamat lengkap, kelurahan, kecamatan, dan kota"
                      required>{{ old('alamat') }}</textarea>

            <small class="text-secondary">
                Masukkan alamat selengkap mungkin agar lokasi mudah ditemukan.
            </small>
        </div>

        <div class="mb-3">
            <button type="button" class="btn btn-primary" id="btnCariLokasi">
                <i class="bi bi-search me-1"></i>
                Cari Lokasi pada Peta
            </button>

            <div id="pesanLokasi" class="mt-2"></div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Pratinjau Lokasi</label>

            <div id="mapLokasi"
                 style="height: 350px; width: 100%; border-radius: 10px;">
            </div>

            <small class="text-secondary">
                Pastikan titik peta sesuai dengan lokasi sampah yang dilaporkan.
            </small>
        </div>

        {{-- Koordinat disimpan secara otomatis --}}
        <input type="hidden"
               name="latitude"
               id="latitude"
               value="{{ old('latitude') }}">

        <input type="hidden"
               name="longitude"
               id="longitude"
               value="{{ old('longitude') }}">

        <div class="mb-3">
            <label class="form-label">Deskripsi Sampah <span class="text-danger">*</span></label>

            <textarea name="deskripsi"
                      class="form-control"
                      rows="3"
                      placeholder="Jelaskan kondisi dan jenis sampah yang ditemukan"
                      required>{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Laporan <span class="text-danger">*</span></label>

            <input type="date"
                   name="tanggal_laporan"
                   class="form-control"
                   value="{{ old('tanggal_laporan') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Foto Sampah</label>

            <input type="file"
                   name="foto"
                   class="form-control"
                   accept=".jpg,.jpeg,.png">

            <small class="text-secondary">
                Format JPG, JPEG, PNG. Maksimal 2 MB.
            </small>
        </div>

        <div class="d-flex gap-2 mt-4">

            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-2"></i>
                Kirim Laporan
            </button>

            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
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

    // Membuat peta
    const map = L.map('mapLokasi').setView([-6.200000, 106.816666], 11);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let marker = null;

    const alamat = document.getElementById('alamat');
    const latitude = document.getElementById('latitude');
    const longitude = document.getElementById('longitude');
    const pesan = document.getElementById('pesanLokasi');
    const tombol = document.getElementById('btnCariLokasi');

    // Mencari koordinat berdasarkan alamat
    tombol.addEventListener('click', async function () {

        const alamatInput = alamat.value.trim();

        if (alamatInput === '') {
            pesan.innerHTML = '<div class="alert alert-warning">Masukkan alamat terlebih dahulu.</div>';
            alamat.focus();
            return;
        }

        tombol.disabled = true;
        tombol.innerHTML = 'Sedang mencari lokasi...';

        pesan.innerHTML = '';

        try {

            const query = alamatInput + ', Indonesia';

            const url = 'https://nominatim.openstreetmap.org/search?format=jsonv2&limit=5&countrycodes=id&q='
                + encodeURIComponent(query);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Gagal menghubungi layanan peta.');
            }

            const data = await response.json();

            if (data.length === 0) {
                pesan.innerHTML = `
                    <div class="alert alert-warning">
                        Lokasi tidak ditemukan.
                        Silakan periksa kembali alamat yang dimasukkan.
                    </div>
                `;
                latitude.value = '';
                longitude.value = '';
                return;
            }

            // Menggunakan hasil pencarian pertama
            const lokasi = data[0];

            const lat = parseFloat(lokasi.lat);
            const lon = parseFloat(lokasi.lon);

            latitude.value = lat;
            longitude.value = lon;

            // Memindahkan peta ke lokasi
            map.setView([lat, lon], 17);

            if (marker) {
                map.removeLayer(marker);
            }

            marker = L.marker([lat, lon]).addTo(map);

            marker.bindPopup('Lokasi sampah').openPopup();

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
                    Gagal mencari lokasi. Periksa koneksi internet dan coba kembali.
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

    // Jika alamat diubah, koordinat lama harus dicari ulang
    alamat.addEventListener('input', function () {
        latitude.value = '';
        longitude.value = '';

        pesan.innerHTML = '';

        if (marker) {
            map.removeLayer(marker);
            marker = null;
        }
    });

    // Validasi sebelum laporan dikirim
    document.getElementById('formLaporan').addEventListener('submit', function (event) {

        if (!latitude.value || !longitude.value) {
            event.preventDefault();

            pesan.innerHTML = `
                <div class="alert alert-warning">
                    Silakan klik Cari Lokasi pada Peta terlebih dahulu
                    sebelum mengirim laporan.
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
