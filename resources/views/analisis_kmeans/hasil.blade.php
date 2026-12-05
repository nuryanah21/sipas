@extends('layouts.app')

@section('title', 'Hasil Analisis K-Means')

@section('page_heading', 'Hasil Analisis K-Means')

@section('content')

<div class="card card-custom p-4">

@if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
    </div>
@endif

    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h5 class="fw-bold mb-1">
                Hasil Pengelompokan Persebaran Sampah
            </h5>
            <p class="text-muted mb-0">
                Hasil pengelompokan menggunakan algoritma K-Means.
            </p>
        </div>

        <!-- <a href="{{ route('analisis_kmeans.index') }}"
           class="btn btn-secondary mt-2">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali
        </a> -->
        <a href="{{ route('laporan_analisis.pdf') }}" class="btn btn-danger" target="_blank">
           <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
        </a>
    </div>

    <div class="row mb-4">

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Jumlah Cluster</h6>
                <h2 class="fw-bold text-primary">
                    {{ $analisis->jumlah_cluster }}
                </h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Jumlah Iterasi</h6>
                <h2 class="fw-bold text-success">
                    {{ $analisis->jumlah_iterasi }}
                </h2>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm p-3">
                <h6 class="text-muted">Nilai SSE</h6>
                <h2 class="fw-bold text-warning">
                    {{ number_format((float) $analisis->nilai_sse, 6, ',', '.') }}
                </h2>
            </div>
        </div>

    </div>

    <hr>

    <h5 class="fw-bold mb-3">
    Ringkasan Anggota Cluster
</h5>

<div class="row mb-4">

    @foreach($ringkasan_cluster as $ringkasan)

        <div class="col-md-4 col-lg-3 mb-3">

            <div class="card border-0 shadow-sm p-3 h-100">

                <h6 class="text-muted">
                    Cluster {{ $ringkasan['cluster'] }}
                </h6>

                <h2 class="fw-bold text-primary">
                    {{ $ringkasan['jumlah_lokasi'] }}
                </h2>

                <small class="text-muted">
                    Jumlah lokasi
                </small>

                <hr>

                <h5 class="fw-bold text-success">
                    {{ number_format($ringkasan['total_volume'], 2, ',', '.') }} Kg
                </h5>

                <small class="text-muted">
                    Total volume sampah
                </small>

            </div>

        </div>

    @endforeach

</div>

<hr>

<h5 class="fw-bold mb-3">
    Visualisasi Hasil Clustering
</h5>

<div class="row mb-4">

    <div class="col-md-6 mb-4">

        <div class="card border-0 shadow-sm p-3">

            <h6 class="fw-bold mb-3">
                Jumlah Lokasi per Cluster
            </h6>

            <canvas id="grafikJumlahCluster"></canvas>

        </div>

    </div>

    <div class="col-md-6 mb-4">

        <div class="card border-0 shadow-sm p-3">

            <h6 class="fw-bold mb-3">
                Total Volume Sampah per Cluster
            </h6>

            <canvas id="grafikVolumeCluster"></canvas>

        </div>

    </div>

</div>

  <hr class="my-4">

<h5 class="fw-bold mb-3">
    Peta Persebaran Sampah berdasarkan Cluster
</h5>

<p class="text-muted">
    Peta menampilkan lokasi sampah berdasarkan hasil
    pengelompokan algoritma K-Means.
</p>

<div id="petaCluster" style="height: 450px; width: 100%; border-radius: 10px;"></div>

<div class="mt-3">
    @foreach($ringkasan_cluster as $ringkasan)

        @php
            $warnaLegenda = [
                1 => '#ef4444',
                2 => '#2563eb',
                3 => '#16a34a',
                4 => '#f59e0b',
                5 => '#a855f7',
                6 => '#991b1b',
                7 => '#0d9488',
                8 => '#166534',
                9 => '#1d4ed8',
                10 => '#000000',
            ];

            $warna = $warnaLegenda[$ringkasan['cluster']] ?? '#6b7280';
        @endphp

        <span class="badge me-2 mb-2"
              style="background-color: {{ $warna }}; color: white;">
            Cluster {{ $ringkasan['cluster'] }}
        </span>

    @endforeach
</div>

<hr class="my-4">

{{-- RINGKASAN KARAKTERISTIK CLUSTER --}}
        <h5 class="fw-bold mb-3">Karakteristik Setiap Cluster</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Cluster</th>
                        <th>Jumlah Lokasi</th>
                        <th>Total Volume (Kg)</th>
                        <th>Rata-rata Volume (Kg)</th>
                        <th>Volume Minimum (Kg)</th>
                        <th>Volume Maksimum (Kg)</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($ringkasan_cluster as $ringkasan)
                        <tr>
                            <td>
                                <strong>Cluster {{ $ringkasan['cluster'] }}</strong>
                            </td>

                            <td>
                                {{ $ringkasan['jumlah_lokasi'] }}
                            </td>

                            <td>
                                {{ number_format($ringkasan['total_volume'], 2, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format($ringkasan['rata_rata_volume'], 2, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format($ringkasan['volume_minimum'], 2, ',', '.') }}
                            </td>

                            <td>
                                {{ number_format($ringkasan['volume_maksimum'], 2, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>


{{-- INTERPRETASI HASIL CLUSTER --}}
<hr class="my-4">

    <h5 class="fw-bold mb-3">Interpretasi Hasil Cluster</h5>

    <div class="table-responsive">
        <p>
            Berikut merupakan interpretasi karakteristik masing-masing
            cluster berdasarkan rata-rata volume sampah pada dataset:
        </p>

        @foreach($ringkasan_cluster as $ringkasan)

            @php
                $rataRata = $ringkasan['rata_rata_volume'];

                if ($rataRata <= 250) {
                    $kategori = 'Rendah';
                    $deskripsi = 'Cluster ini memiliki rata-rata volume sampah yang relatif rendah berdasarkan batas klasifikasi yang digunakan.';
                    $warna = 'success';
                } elseif ($rataRata <= 400) {
                    $kategori = 'Sedang';
                    $deskripsi = 'Cluster ini memiliki rata-rata volume sampah pada kategori sedang berdasarkan batas klasifikasi yang digunakan.';
                    $warna = 'warning';
                } else {
                    $kategori = 'Tinggi';
                    $deskripsi = 'Cluster ini memiliki rata-rata volume sampah yang relatif tinggi berdasarkan batas klasifikasi yang digunakan.';
                    $warna = 'danger';
                }
            @endphp

            <div class="alert alert-{{ $warna }} mb-3">
                <h6 class="mb-2">
                    <strong>Cluster {{ $ringkasan['cluster'] }}</strong>
                    -
                    {{ $kategori }}
                </h6>

                <p class="mb-1">
                    Cluster {{ $ringkasan['cluster'] }} terdiri dari
                    {{ $ringkasan['jumlah_lokasi'] }} lokasi dengan
                    total volume sampah sebesar
                    {{ number_format($ringkasan['total_volume'], 2, ',', '.') }} Kg
                    dan rata-rata volume sampah sebesar
                    {{ number_format($ringkasan['rata_rata_volume'], 2, ',', '.') }} Kg.
                </p>

                <p class="mb-0">
                    {{ $deskripsi }}
                </p>
            </div>

        @endforeach

        <div class="alert alert-info mt-3">
            <strong>Catatan klasifikasi:</strong>
            Kategori rendah, sedang, dan tinggi pada interpretasi ini
            menggunakan batas rata-rata volume sampah yang ditetapkan
            sementara, yaitu rendah sampai dengan 250 Kg, sedang di atas
            250 Kg sampai dengan 400 Kg, dan tinggi di atas 400 Kg.
            Batas klasifikasi ini merupakan aturan interpretasi tambahan,
            bukan keluaran asli algoritma K-Means.
        </div>
    </div>   

{{-- CARD TABEL HASIL CLUSTERING --}}
<hr class="my-4">
    <h5 class="fw-bold mb-3">
        Tabel Hasil Clustering
    </h5>

    <div class="table-responsive">

        <table class="table table-bordered table-striped align-middle">

            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Lokasi</th>
                    <th>Wilayah</th>
                    <th>Jenis Sampah</th>
                    <th>Volume Sampah (Kg)</th>
                    <th>Cluster</th>
                    <th>Jarak Centroid</th>
                </tr>
            </thead>

            <tbody>

                @forelse($hasil as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->dataset->nama_lokasi ?? '-' }}
                        </td>

                        <td>
                            {{ $item->dataset->wilayah ?? '-' }}
                        </td>

                        <td>
                            {{ $item->dataset->jenis_sampah ?? '-' }}
                        </td>

                        <td>
                            {{ number_format((float) ($item->dataset->volume_sampah ?? 0), 2, ',', '.') }}
                        </td>

                        <td>
    @php
        $warnaClusterTabel = [
            1 => '#ef4444',
            2 => '#2563eb',
            3 => '#16a34a',
            4 => '#f59e0b',
            5 => '#a855f7',
            6 => '#991b1b',
            7 => '#0d9488',
            8 => '#166534',
            9 => '#1d4ed8',
            10 => '#000000',
        ];

        $warnaTabel = $warnaClusterTabel[$item->cluster] ?? '#6b7280';
    @endphp

    <span class="badge"
          style="background-color: {{ $warnaTabel }}; color: white;">
        Cluster {{ $item->cluster }}
    </span>
</td>

                        <td>
                            {{ number_format((float) $item->jarak_centroid, 6, ',', '.') }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum terdapat hasil clustering.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labelCluster = @json(
        array_column($ringkasan_cluster, 'cluster')
    );

    const jumlahLokasi = @json(
        array_column($ringkasan_cluster, 'jumlah_lokasi')
    );

    const totalVolume = @json(
        array_column($ringkasan_cluster, 'total_volume')
    );

    // Grafik jumlah lokasi
    new Chart(document.getElementById('grafikJumlahCluster'), {
        type: 'bar',

        data: {
            labels: labelCluster.map(c => 'Cluster ' + c),

            datasets: [{
                label: 'Jumlah Lokasi',
                data: jumlahLokasi,
                borderWidth: 1
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Grafik total volume sampah
    new Chart(document.getElementById('grafikVolumeCluster'), {
        type: 'bar',

        data: {
            labels: labelCluster.map(c => 'Cluster ' + c),

            datasets: [{
                label: 'Total Volume (Kg)',
                data: totalVolume,
                borderWidth: 1
            }]
        },

        options: {
            responsive: true,

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>

<link rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

@php
    $dataClusterJson = $hasil->map(function ($item) {
        return [
            'nama_lokasi' => $item->dataset->nama_lokasi ?? '-',
            'wilayah' => $item->dataset->wilayah ?? '-',
            'jenis_sampah' => $item->dataset->jenis_sampah ?? '-',
            'volume' => (float) ($item->dataset->volume_sampah ?? 0),
            'latitude' => (float) ($item->dataset->latitude ?? 0),
            'longitude' => (float) ($item->dataset->longitude ?? 0),
            'cluster' => $item->cluster
        ];
    })->values()->toArray();
@endphp

<script>
    const dataCluster = @json($dataClusterJson);

    const petaCluster = L.map('petaCluster').setView(
        [-6.2, 106.8],
        11
    );

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(petaCluster);

    const warnaCluster = {
        1: 'red',
        2: 'blue',
        3: 'green',
        4: 'orange',
        5: 'purple',
        6: 'darkred',
        7: 'cadetblue',
        8: 'darkgreen',
        9: 'darkblue',
        10: 'black'
    };

    dataCluster.forEach(function(data) {

        if (!data.latitude || !data.longitude) {
            return;
        }

        const warna = warnaCluster[data.cluster] || 'gray';

        const marker = L.circleMarker(
            [data.latitude, data.longitude],
            {
                radius: 10,
                color: warna,
                fillColor: warna,
                fillOpacity: 0.8
            }
        ).addTo(petaCluster);

        marker.bindPopup(`
            <b>${data.nama_lokasi}</b><br>
            Wilayah: ${data.wilayah}<br>
            Jenis Sampah: ${data.jenis_sampah}<br>
            Volume: ${data.volume} Kg<br>
            <b>Cluster ${data.cluster}</b>
        `);
    });

    if (dataCluster.length > 0) {

        const titik = dataCluster
            .filter(data => data.latitude && data.longitude)
            .map(data => [data.latitude, data.longitude]);

        if (titik.length > 0) {
            petaCluster.fitBounds(titik);
        }
    }
</script>

@endsection