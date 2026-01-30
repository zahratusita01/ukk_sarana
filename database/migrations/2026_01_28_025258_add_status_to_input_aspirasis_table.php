<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToInputAspirasisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('input_aspirasis', function (Blueprint $table) {
            $table->enum('status', ['Aktif', 'Proses', 'Selesai'])->default('Aktif')->after('ket');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('input_aspirasis', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
