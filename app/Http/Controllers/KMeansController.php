<?php

namespace App\Http\Controllers;

use App\Models\Dataset;
use App\Models\AnalisisKmeans;

class KMeansController extends Controller
{
    public function index()
    {
        $jumlah_dataset = Dataset::count();

        $analisis_terakhir = AnalisisKmeans::latest()->first();

        return view('analisis_kmeans.index', compact(
            'jumlah_dataset',
            'analisis_terakhir'
        ));
    }
}