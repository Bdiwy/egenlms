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
            // $table->after('member_course_id',function($table){
                $table->float('teacher_absent_hours')->default(0)->after('student_absent_hours');
                $table->float('trials_number')->default(0)->after('classes_number');
            // });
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
