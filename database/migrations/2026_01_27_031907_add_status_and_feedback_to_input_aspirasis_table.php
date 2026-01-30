<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusAndFeedbackToInputAspirasisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Migration ini sudah tidak digunakan, status dan feedback sudah ada di create_input_aspirasis_table
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('input_aspirasis', function (Blueprint $table) {
            $table->dropColumn(['status', 'feedback']);
        });
    }
}
