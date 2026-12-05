<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lokasi_sampahs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('wilayah_id')
                ->constrained('wilayahs')
                ->cascadeOnDelete();

            $table->foreignId('jenis_sampah_id')
                ->constrained('jenis_sampah')
                ->cascadeOnDelete();

            $table->string('nama_lokasi');
            $table->text('alamat')->nullable();

            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            $table->decimal('volume_sampah', 10, 2)->default(0);

            $table->date('tanggal_pengamatan');

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lokasi_sampahs');
    }
};