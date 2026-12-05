<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wilayahs', function (Blueprint $table) {
            $table->string('nama_wilayah');
            $table->string('kecamatan')->nullable();
            $table->string('kelurahan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('wilayahs', function (Blueprint $table) {
            $table->dropColumn([
                'nama_wilayah',
                'kecamatan',
                'kelurahan'
            ]);
        });
    }
};