<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LokasiSampah extends Model
{
    protected $table = 'lokasi_sampahs';

    protected $fillable = [
        'wilayah_id',
        'jenis_sampah_id',
        'nama_lokasi',
        'alamat',
        'latitude',
        'longitude',
        'volume_sampah',
        'tanggal_pengamatan',
        'keterangan'
    ];

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function jenisSampah()
    {
        return $this->belongsTo(JenisSampah::class);
    }
}