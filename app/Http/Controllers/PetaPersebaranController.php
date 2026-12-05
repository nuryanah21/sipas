<?php

namespace App\Http\Controllers;

use App\Models\LokasiSampah;
use App\Models\LaporanSampah;

class PetaPersebaranController extends Controller
{
    public function index()
    {
        // Data lokasi sampah dari Master Data
        $lokasi_sampah = LokasiSampah::with(['wilayah', 'jenisSampah'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        // Data lokasi dari laporan masyarakat
        $laporan_sampah = LaporanSampah::whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        return view('peta_persebaran.index', compact(
            'lokasi_sampah',
            'laporan_sampah'
        ));
    }
}
