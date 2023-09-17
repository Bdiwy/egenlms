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
        Schema::create('teacher_salary_classes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('duration')->default(0);
            $table->string('type')->default('0');
            $table->string('status')->default('0');

            $table->unsignedInteger('teacher_salary_id')->nullable();
            $table->foreign('teacher_salary_id')->references('id')->on('teacher_salaries')->onDelete('SET NULL');
            $table->unsignedBigInteger('member_course_detail_id')->nullable();
            $table->foreign('member_course_detail_id')->references('id')->on('member_course_details')->onDelete('SET NULL');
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
        Schema::dropIfExists('teacher_salary_class_details');
    }
};
