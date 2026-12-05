<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanSampah extends Model
{
    protected $table = 'laporan_sampahs';

    protected $fillable = [
        'user_id',
        'nama_pelapor',
        'nama_lokasi',
        'alamat',
        'deskripsi',
        'latitude',
        'longitude',
        'foto',
        'status',
        'tanggal_laporan',
    ];
}