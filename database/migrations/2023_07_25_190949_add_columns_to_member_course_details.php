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
        Schema::table('member_course_details', function (Blueprint $table) {
            $table->after('id', function ($table) {
                $table->unsignedBigInteger('parent_id')->nullable();
                $table->foreign('parent_id')->references('id')->on('students')->onDelete('SET NULL');

                $table->unsignedBigInteger('student_id')->nullable();
                $table->foreign('student_id')->references('id')->on('family_members')->onDelete('SET NULL');

                $table->unsignedBigInteger('teacher_id')->nullable();
                $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('SET NULL');

                $table->dropColumn('date');
                $table->dropColumn('time');

                $table->date('admin_date')->nullable();
                $table->date('student_date')->nullable();
                $table->date('teacher_date')->nullable();
                
                $table->time('admin_time')->nullable();
                $table->time('student_time')->nullable();
                $table->time('teacher_time')->nullable();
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
        Schema::table('member_course_details', function (Blueprint $table) {
            //
        });
    }
};
