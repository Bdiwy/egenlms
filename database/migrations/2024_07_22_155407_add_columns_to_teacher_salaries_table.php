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
        Schema::table('teacher_salaries', function (Blueprint $table) {
            $table->integer('attended_number_group')->default(0);
            $table->integer('teacher_absent_number_group')->default(0);
            $table->float('attended_hours_group')->default(0);
            $table->float('teacher_absent_hour_group')->default(0);

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('teacher_salaries', function (Blueprint $table) {
            //
        });
    }
};
