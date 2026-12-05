<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\AnalisisKmeans;
use App\Models\HasilKmeans;
use App\Services\KMeansService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalisisKMeansController extends Controller
{
    public function proses(Request $request)
    {
        $request->validate([
            'jumlah_cluster' => 'required|integer|min:2|max:10',
        ], [
            'jumlah_cluster.required' => 'Jumlah cluster wajib dipilih.',
            'jumlah_cluster.integer' => 'Jumlah cluster harus berupa angka.',
            'jumlah_cluster.min' => 'Jumlah cluster minimal 2.',
            'jumlah_cluster.max' => 'Jumlah cluster maksimal 10.',
        ]);

        // Mengambil dataset yang memiliki koordinat dan volume
        $dataset = Dataset::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->whereNotNull('volume_sampah')
            ->get();

        $jumlahData = $dataset->count();
        $k = (int) $request->jumlah_cluster;

        // Memastikan jumlah dataset mencukupi
        if ($jumlahData < $k) {
            return back()->with(
                'error',
                'Jumlah dataset valid tidak mencukupi untuk jumlah cluster yang dipilih.'
            );
        }

        // Menyiapkan data untuk algoritma K-Means
        $data = $dataset->map(function ($item) {
            return [
                'id' => $item->id,
                'latitude' => $item->latitude,
                'longitude' => $item->longitude,
                'volume_sampah' => $item->volume_sampah,
            ];
        })->toArray();

        // Menjalankan algoritma K-Means
        $service = new KMeansService();

        try {
            $hasilAnalisis = $service->run($data, $k);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        // Menyimpan riwayat dan hasil clustering
        DB::transaction(function () use ($k, $hasilAnalisis) {

            $analisis = AnalisisKmeans::create([
                'jumlah_cluster' => $k,
                'jumlah_iterasi' => $hasilAnalisis['jumlah_iterasi'],
                'nilai_sse' => $hasilAnalisis['sse'],
                'status' => 'selesai',
            ]);

            foreach ($hasilAnalisis['hasil'] as $hasil) {
                HasilKmeans::create([
                    'analisis_id' => $analisis->id,
                    'dataset_id' => $hasil['dataset_id'],
                    'cluster' => $hasil['cluster'],
                    'jarak_centroid' => $hasil['jarak_centroid'],
                ]);
            }
        });

        return redirect()
    ->route('analisis_kmeans.hasil')
    ->with(
        'success',
        'Analisis K-Means berhasil dijalankan dan hasilnya telah disimpan.'
    );
    }

   public function hasil()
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
            'volume_minimum' => $jumlahLokasi > 0
                ? $volume->min()
                : 0,
            'volume_maksimum' => $jumlahLokasi > 0
                ? $volume->max()
                : 0,
        ];
    }

    return view('analisis_kmeans.hasil', compact(
        'analisis',
        'hasil',
        'ringkasan_cluster'
    ));
}
}