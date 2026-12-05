<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analisis_kmeans', function (Blueprint $table) {
            $table->id();
            $table->integer('jumlah_cluster');
            $table->integer('jumlah_iterasi')->nullable();
            $table->decimal('nilai_sse', 15, 6)->nullable();
            $table->string('status')->default('selesai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analisis_kmeans');
    }
};