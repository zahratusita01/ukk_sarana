<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop tabel pengaduans dan buat tabel aspirasis baru
        Schema::dropIfExists('pengaduans');

        Schema::create('aspirasis', function (Blueprint $table) {
            $table->id('id_aspirasi');
            $table->unsignedBigInteger('id_kategori');
            $table->enum('status', ['Menunggu', 'Proses', 'Selesai'])->default('Menunggu');
            $table->integer('feedback')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('id_kategori')->references('id_kategori')->on('kategoris')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};
