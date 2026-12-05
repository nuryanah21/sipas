<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnalisisKmeans extends Model
{
    protected $table = 'analisis_kmeans';

    protected $fillable = [
        'jumlah_cluster',
        'jumlah_iterasi',
        'nilai_sse',
        'status',
    ];

    public function hasil()
    {
        return $this->hasMany(HasilKmeans::class, 'analisis_id');
    }
}