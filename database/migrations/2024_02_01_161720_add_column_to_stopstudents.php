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
        Schema::table('stopstudents', function (Blueprint $table) {
            $table->boolean('status')->default(true); // 1 => active suspend | 2 => not active suspend
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stopstudents', function (Blueprint $table) {
            //
        });
    }
};
