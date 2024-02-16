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
            $table->after('teacher_reminder_at',function ($table){
                $table->longText('teacher_url')->nullable();
                $table->string('student_url')->nullable();
                $table->string('meeting_no')->nullable();
                $table->string('room_code')->nullable();
                $table->longText('session_records')->nullable();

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
