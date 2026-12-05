<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_kmeans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('analisis_id')
                ->constrained('analisis_kmeans')
                ->onDelete('cascade');

            $table->foreignId('dataset_id')
                ->constrained('datasets')
                ->onDelete('cascade');

            $table->integer('cluster');
            $table->decimal('jarak_centroid', 15, 6)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_kmeans');
    }
};