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
            $table->after('total_hours',function ($table){
                $table->integer('student_absent_number')->default(0);
            });
            $table->after('student_absent_hours',function ($table){
                $table->integer('teacher_absent_number')->default(0);
            });
            $table->after('teacher_absent_hours',function ($table){
                $table->integer('attended_number')->default(0);
            });

            

            $table->after('attended_hours',function ($table){
                $table->integer('student_absent_number_trial')->default(0);
            });
            $table->after('student_absent_hours_trial',function ($table){
                $table->integer('teacher_absent_number_trial')->default(0);
            });
            $table->after('teacher_absent_hours_trial',function ($table){
                $table->integer('attended_number_trial')->default(0);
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
        Schema::table('teacher_salaries', function (Blueprint $table) {
            //
        });
    }
};
