<?php

namespace App\Services;

class KMeansService
{
    public function run(array $data, int $k)
    {
        $jumlahData = count($data);

        if ($jumlahData === 0) {
            throw new \Exception('Dataset tidak tersedia.');
        }

        if ($k < 2 || $k > $jumlahData) {
            throw new \Exception(
                'Jumlah cluster harus minimal 2 dan tidak boleh melebihi jumlah dataset.'
            );
        }

        // 1. Mengambil fitur numerik
        $features = [];

        foreach ($data as $item) {
            $features[] = [
                (float) $item['latitude'],
                (float) $item['longitude'],
                (float) $item['volume_sampah'],
            ];
        }

        // 2. Normalisasi Min-Max
        $min = [];
        $max = [];

        for ($j = 0; $j < 3; $j++) {
            $values = array_column($features, $j);

            $min[$j] = min($values);
            $max[$j] = max($values);
        }

        $normalized = [];

        foreach ($features as $row) {
            $hasil = [];

            for ($j = 0; $j < 3; $j++) {
                if ($max[$j] == $min[$j]) {
                    $hasil[$j] = 0;
                } else {
                    $hasil[$j] =
                        ($row[$j] - $min[$j]) /
                        ($max[$j] - $min[$j]);
                }
            }

            $normalized[] = $hasil;
        }

        // 3. Menentukan centroid awal secara deterministik
        $centroids = [];

        for ($c = 0; $c < $k; $c++) {
            $index = (int) floor(($c * $jumlahData) / $k);

            $centroids[] = $normalized[$index];
        }

        $labels = [];
        $maxIterasi = 100;
        $iterasi = 0;

        // 4. Proses iterasi K-Means
        for ($iterasi = 1; $iterasi <= $maxIterasi; $iterasi++) {

            $labelsBaru = [];

            // Menghitung jarak dan menentukan cluster terdekat
            foreach ($normalized as $row) {

                $jarakTerpendek = PHP_FLOAT_MAX;
                $clusterTerpilih = 0;

                foreach ($centroids as $c => $centroid) {

                    $jarak = 0;

                    for ($j = 0; $j < 3; $j++) {
                        $jarak +=
                            pow($row[$j] - $centroid[$j], 2);
                    }

                    $jarak = sqrt($jarak);

                    if ($jarak < $jarakTerpendek) {
                        $jarakTerpendek = $jarak;
                        $clusterTerpilih = $c;
                    }
                }

                $labelsBaru[] = $clusterTerpilih;
            }

            // 5. Menghitung centroid baru
            $centroidsBaru = [];

            for ($c = 0; $c < $k; $c++) {

                $anggota = [];

                foreach ($normalized as $i => $row) {
                    if ($labelsBaru[$i] === $c) {
                        $anggota[] = $row;
                    }
                }

                if (count($anggota) === 0) {
                    $centroidsBaru[] = $centroids[$c];
                    continue;
                }

                $centroidBaru = [];

                for ($j = 0; $j < 3; $j++) {
                    $nilai = array_column($anggota, $j);

                    $centroidBaru[$j] =
                        array_sum($nilai) / count($nilai);
                }

                $centroidsBaru[] = $centroidBaru;
            }

            // 6. Mengecek perubahan centroid
            $berubah = false;

            foreach ($centroids as $c => $centroidLama) {
                for ($j = 0; $j < 3; $j++) {
                    if (
                        abs(
                            $centroidsBaru[$c][$j] -
                            $centroidLama[$j]
                        ) > 0.000001
                    ) {
                        $berubah = true;
                    }
                }
            }

            $centroids = $centroidsBaru;
            $labels = $labelsBaru;

            if (!$berubah) {
                break;
            }
        }

        // 7. Menghitung SSE
        $sse = 0;

        $hasil = [];

        foreach ($normalized as $i => $row) {

            $cluster = $labels[$i];
            $centroid = $centroids[$cluster];

            $jarakKuadrat = 0;

            for ($j = 0; $j < 3; $j++) {
                $jarakKuadrat +=
                    pow($row[$j] - $centroid[$j], 2);
            }

            $jarak = sqrt($jarakKuadrat);

            $sse += $jarakKuadrat;

            $hasil[] = [
                'dataset_id' => $data[$i]['id'],
                'cluster' => $cluster + 1,
                'jarak_centroid' => $jarak,
            ];
        }

        return [
            'hasil' => $hasil,
            'centroids' => $centroids,
            'jumlah_iterasi' => $iterasi,
            'sse' => $sse,
        ];
    }
}