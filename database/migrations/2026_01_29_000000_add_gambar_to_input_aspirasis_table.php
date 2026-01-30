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
        Schema::table('input_aspirasis', function (Blueprint $table) {
            // Add gambar column after 'ket' to avoid dependency on 'feedback' column ordering
            $table->string('gambar')->nullable()->after('ket');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('input_aspirasis', function (Blueprint $table) {
            $table->dropColumn('gambar');
        });
    }
};