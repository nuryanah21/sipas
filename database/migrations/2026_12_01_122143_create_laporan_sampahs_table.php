<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_sampahs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('nama_pelapor');
            $table->string('nama_lokasi');
            $table->text('alamat');
            $table->text('deskripsi');

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->string('foto')->nullable();

            $table->enum('status', [
                'Menunggu',
                'Diverifikasi',
                'Ditangani',
                'Selesai'
            ])->default('Menunggu');

            $table->date('tanggal_laporan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_sampahs');
    }
};