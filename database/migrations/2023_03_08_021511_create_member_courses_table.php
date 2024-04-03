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
        Schema::create('member_courses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('start_date')->nullable();
            // $table->string('to_date')->nullable();
            // $table->date('date')->nullable();
            // $table->time('time')->nullable();
            // $table->integer('duration')->nullable();
            $table->float('update_hours')->nullable();
            $table->float('total_hours')->nullable();
            $table->float('price')->nullable();
            $table->string('status');
            // foreignKeys
            $table->unsignedBigInteger('family_member_id');
            $table->foreign('family_member_id')->references('id')->on('family_members')->onDelete('cascade');
            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('students')->onDelete('cascade');
            $table->unsignedBigInteger('teacher_id');
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('cascade');
            $table->unsignedBigInteger('course_id');
            $table->foreign('course_id')->references('id')->on('courses')->onDelete('cascade');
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
        Schema::dropIfExists('member_courses');
    }
};
