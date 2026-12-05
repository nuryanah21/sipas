<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AnalisisKmeans;
use App\Models\HasilKmeans;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanAnalisisController extends Controller
{
    public function cetakPdf()
    {
        $analisis = AnalisisKmeans::latest()->first();

        if (!$analisis) {
            return redirect()
                ->route('analisis_kmeans.index')
                ->with('error', 'Belum ada hasil analisis K-Means.');
        }

        $hasil = HasilKmeans::with('dataset')
            ->where('analisis_id', $analisis->id)
            ->get()
            ->sortBy('cluster');

        $ringkasan_cluster = [];

        for ($c = 1; $c <= $analisis->jumlah_cluster; $c++) {

            $anggota = $hasil->where('cluster', $c);

            $volume = $anggota->map(function ($item) {
                return (float) ($item->dataset->volume_sampah ?? 0);
            });

            $jumlahLokasi = $anggota->count();
            $totalVolume = $volume->sum();

            $ringkasan_cluster[] = [
                'cluster' => $c,
                'jumlah_lokasi' => $jumlahLokasi,
                'total_volume' => $totalVolume,
                'rata_rata_volume' => $jumlahLokasi > 0
                    ? $totalVolume / $jumlahLokasi
                    : 0,
            ];
        }

        $pdf = Pdf::loadView('analisis_kmeans.pdf', compact(
            'analisis',
            'hasil',
            'ringkasan_cluster'
        ));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-hasil-analisis-kmeans.pdf');
    }
}
