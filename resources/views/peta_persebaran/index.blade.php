@extends('layouts.app')

@section('title', 'Peta Persebaran')
@section('page_heading', 'Peta Persebaran Sampah')

@section('content')

<div class="container-fluid">

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h4 class="mb-0">Peta Persebaran Sampah</h4>
        </div>

        <div class="card-body">

            <p>
                Peta ini menampilkan persebaran lokasi sampah
                berdasarkan data yang telah tersimpan di sistem SIPAS.
            </p>

            <div id="map" style="height: 500px; width: 100%; border-radius: 10px;"></div>


<!-- Legenda Peta -->
<div class="mt-3 d-flex flex-wrap gap-4 align-items-center">

    <div class="d-flex align-items-center gap-2">
        <span style="width: 14px; height: 14px; background-color: #3388ff; border-radius: 50%; display: inline-block;"></span>
        <span>Lokasi Sampah (Master Data)</span>
    </div>

    <div class="d-flex align-items-center gap-2">
        <span style="width: 14px; height: 14px; background-color: #dc3545; border-radius: 50%; display: inline-block;"></span>
        <span>Laporan Masyarakat</span>
    </div>

</div>


        </div>
    </div>

</div>

@endsection

@section('scripts')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

    // Membuat peta
    var map = L.map('map').setView([-6.200000, 106.816666], 11);

    // Menggunakan OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Data lokasi dari database
    var dataLokasi = @json($lokasi_sampah);

    // Menampilkan marker
    dataLokasi.forEach(function(item) {

        var marker = L.marker([
            parseFloat(item.latitude),
            parseFloat(item.longitude)
        ]).addTo(map);

        marker.bindPopup(`
            <strong>${item.nama_lokasi}</strong><br>
            Wilayah: ${item.wilayah ? item.wilayah.nama_wilayah : '-'}<br>
            Jenis Sampah: ${item.jenis_sampah ? item.jenis_sampah.nama_jenis : '-'}<br>
            Volume: ${item.volume_sampah} Kg<br>
            Alamat: ${item.alamat}
        `);

    });


// Data laporan masyarakat dari database
var dataLaporan = @json($laporan_sampah);

// Icon merah untuk laporan masyarakat
var iconLaporan = L.icon({
    iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
    iconSize: [25, 41],
    iconAnchor: [12, 41],
    popupAnchor: [1, -34],
    shadowSize: [41, 41]
});

// Menampilkan marker laporan masyarakat
dataLaporan.forEach(function(item) {

    var marker = L.marker([
        parseFloat(item.latitude),
        parseFloat(item.longitude)
    ], {
        icon: iconLaporan
    }).addTo(map);

    marker.bindPopup(`
        <strong>${item.nama_lokasi}</strong><br>
        Sumber: Laporan Masyarakat<br>
        Pelapor: ${item.nama_pelapor}<br>
        Alamat: ${item.alamat}<br>
        Status: ${item.status}<br>
        Tanggal: ${item.tanggal_laporan}
    `);

});


</script>

@endsection