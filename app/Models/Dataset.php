<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dataset extends Model
{
    protected $table = 'datasets';

    protected $fillable = [
        'nama_lokasi',
        'wilayah',
        'jenis_sampah',
        'latitude',
        'longitude',
        'volume_sampah',
        'tanggal_pengamatan',
    ];
}