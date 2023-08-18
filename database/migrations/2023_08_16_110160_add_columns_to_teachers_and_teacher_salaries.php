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
        // Schema::table('teachers', function (Blueprint $table) {
        //     $table->after('fixed_salary',function($table){
        //         // $table->string('cash_number')->nullable();
        //     });
        // });

        Schema::table('teacher_salaries', function (Blueprint $table) {
            $table->after('attended_hours',function($table){
                $table->string('cash_number')->nullable();
                $table->float('classes_number')->default(0);
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('teachers', function (Blueprint $table) {
        //     //
        // });

        Schema::table('teacher_salaries', function (Blueprint $table) {
            //
        });
    }
};
