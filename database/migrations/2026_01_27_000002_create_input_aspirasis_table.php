<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('input_aspirasis', function (Blueprint $table) {
            $table->id('id_pelaporan'); // Primary key
            $table->integer('nis', unsigned: true); // NIS siswa
            $table->unsignedBigInteger('id_kategori'); // Foreign key ke kategori
            $table->string('lokasi', 50); // Lokasi
            $table->string('ket', 50); // Keterangan singkat
            $table->timestamps(); // Created_at dan updated_at

            // Foreign key constraints
            $table->foreign('nis')->references('nis')->on('siswas')->onDelete('cascade');
            $table->foreign('id_kategori')->references('id_kategori')->on('kategoris')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('input_aspirasis');
    }
};
