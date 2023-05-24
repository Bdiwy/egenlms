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
        Schema::create('family_members', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');


            $table->integer('language')->unsigned()->nullable();
            $table->foreign('language')->references('id')->on('languages')->onDelete('SET NULL');

            $table->integer('age');
            $table->string('gender');

            $table->longText('teacher_note')->nullable();
            $table->longText('admin_note')->nullable();

            $table->integer('active_course_id')->unsigned()->nullable();
            $table->foreign('active_course_id')->references('id')->on('courses')->onDelete('SET NULL');

            $table->integer('additional_course_id')->unsigned()->nullable();
            $table->foreign('additional_course_id')->references('id')->on('courses')->onDelete('SET NULL');


            $table->integer('parent_id')->unsigned()->nullable();
            $table->foreign('parent_id')->references('id')->on('students')->onDelete('cascade');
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
        Schema::dropIfExists('family_members');
    }
};
