<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilKmeans extends Model
{
    protected $table = 'hasil_kmeans';

    protected $fillable = [
        'analisis_id',
        'dataset_id',
        'cluster',
        'jarak_centroid',
    ];

    public function analisis()
    {
        return $this->belongsTo(AnalisisKmeans::class, 'analisis_id');
    }

    public function dataset()
    {
        return $this->belongsTo(Dataset::class, 'dataset_id');
    }
}