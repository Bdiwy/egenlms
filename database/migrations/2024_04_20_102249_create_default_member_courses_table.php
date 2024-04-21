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
        Schema::create('default_member_courses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('member_course_id');
            $table->float('total_hours')->nullable();
            $table->float('price')->nullable();
            // foreignKeys
            $table->unsignedBigInteger('family_member_id');
            $table->foreign('family_member_id')->references('id')->on('family_members')->onDelete('cascade');
            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('students')->onDelete('cascade');
            $table->unsignedBigInteger('teacher_id');
            $table->unsignedDouble('parent_hour_rate')->nullable();
            $table->unsignedDouble('teacher_hour_rate')->nullable();
            $table->unsignedBigInteger('course_id');
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('cascade');
            $table->foreign('member_course_id')->references('id')->on('member_courses')->onDelete('cascade');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
            $table->text('schedule')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('default_member_courses');
    }
};
