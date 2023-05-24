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
            $table->bigIncrements('id');
            $table->string('name');


            $table->unsignedBigInteger('language')->nullable();
            $table->foreign('language')->references('id')->on('languages')->onDelete('SET NULL');

            $table->unsignedBigInteger('age');
            $table->string('gender');

            $table->longText('teacher_note')->nullable();
            $table->longText('admin_note')->nullable();

            $table->unsignedBigInteger('active_course_id')->nullable();
            $table->foreign('active_course_id')->references('id')->on('courses')->onDelete('SET NULL');

            $table->unsignedBigInteger('additional_course_id')->nullable();
            $table->foreign('additional_course_id')->references('id')->on('courses')->onDelete('SET NULL');


            $table->unsignedBigInteger('parent_id')->nullable();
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
