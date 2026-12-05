
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Analisis K-Means</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
            color: #222;
        }

        h2, h3 {
            text-align: center;
        }

        .identitas {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border: 1px solid #777;
            padding: 7px;
            text-align: left;
        }

        th {
            background-color: #e8eeee;
        }

        .ringkasan {
            margin-top: 25px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
        }

        .detail-section {
            page-break-before: always;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }

    </style>
</head>
<body>

    <h2>LAPORAN HASIL ANALISIS K-MEANS</h2>

    <div class="identitas">
        <strong>SIPAS - Sistem Informasi Analisis Penyebaran Sampah</strong>
        <br>
        Laporan Pengelompokan Persebaran Sampah
    </div>

    <h3>Informasi Analisis</h3>

    <table>
        <tr>
            <th>Jumlah Cluster</th>
            <td>{{ $analisis->jumlah_cluster }}</td>
            <th>Jumlah Iterasi</th>
            <td>{{ $analisis->jumlah_iterasi }}</td>
        </tr>
        <tr>
            <th>Nilai SSE</th>
            <td colspan="3">
                {{ number_format($analisis->nilai_sse, 6, ',', '.') }}
            </td>
        </tr>
    </table>

    <h3>Ringkasan Anggota Cluster</h3>

    <table>
        <thead>
            <tr>
                <th>Cluster</th>
                <th>Jumlah Lokasi</th>
                <th>Total Volume (Kg)</th>
                <th>Rata-rata Volume (Kg)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ringkasan_cluster as $ringkasan)
                <tr>
                    <td>Cluster {{ $ringkasan['cluster'] }}</td>
                    <td>{{ $ringkasan['jumlah_lokasi'] }}</td>
                    <td>{{ number_format($ringkasan['total_volume'], 2, ',', '.') }}</td>
                    <td>{{ number_format($ringkasan['rata_rata_volume'], 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>


<h3>Interpretasi Hasil Cluster</h3>

<p>
    Interpretasi cluster dilakukan berdasarkan rata-rata volume
    sampah pada setiap kelompok dengan batas klasifikasi:
    rendah sampai dengan 250 Kg, sedang di atas 250 Kg sampai
    dengan 400 Kg, dan tinggi di atas 400 Kg.
</p>

<table>
    <thead>
        <tr>
            <th>Cluster</th>
            <th>Kategori</th>
            <th>Interpretasi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($ringkasan_cluster as $ringkasan)
            <tr>
                <td>Cluster {{ $ringkasan['cluster'] }}</td>
                <td>
                    @if($ringkasan['rata_rata_volume'] <= 250)
                        Rendah
                    @elseif($ringkasan['rata_rata_volume'] <= 400)
                        Sedang
                    @else
                        Tinggi
                    @endif
                </td>
                <td>
                    @if($ringkasan['rata_rata_volume'] <= 250)
                        Memiliki rata-rata volume sampah relatif rendah.
                    @elseif($ringkasan['rata_rata_volume'] <= 400)
                        Memiliki rata-rata volume sampah kategori sedang.
                    @else
                        Memiliki rata-rata volume sampah relatif tinggi.
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


<div class="detail-section">

    <h3>Detail Hasil Clustering</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Lokasi</th>
                <th>Wilayah</th>
                <th>Jenis Sampah</th>
                <th>Volume (Kg)</th>
                <th>Cluster</th>
                <th>Jarak Centroid</th>
            </tr>
        </thead>
        <tbody>
            @foreach($hasil as $index => $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->dataset->nama_lokasi ?? '-' }}</td>
                    <td>{{ $item->dataset->wilayah ?? '-' }}</td>
                    <td>{{ $item->dataset->jenis_sampah ?? '-' }}</td>
                    <td>{{ number_format($item->dataset->volume_sampah ?? 0, 2, ',', '.') }}</td>
                    <td>Cluster {{ $item->cluster }}</td>
                    <td>{{ number_format($item->jarak_centroid, 6, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>    

    <div class="footer">
        SIPAS - Sistem Informasi Analisis Penyebaran Sampah
    </div>

</body>
</html>
