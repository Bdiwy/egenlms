<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            // $table->dropColumn('start_date');
            // Add new integer column
            $table->string('start_date')->default("01");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            // Drop the newly added column
            // $table->dropColumn('start_date');
            // Add back the old date column
            $table->date('start_date')->nullable();
        });
    }
};
