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
        Schema::create('groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('serial')->unique();
            $table->string('name');
            $table->date('start_date')->nullable();
            $table->float('total_hours')->nullable();
            $table->integer('course_id')->nullable();
            $table->unsignedBigInteger('teacher_id')->nullable();
            $table->foreign('teacher_id')->references('id')->on('teachers')->onDelete('SET NULL');

            $table->longText('students')->nullable();

            $table->float('t_hour_rate')->nullable();
            $table->float('s_hour_rate')->nullable();
            // $table->integer('max_student')->nullable();
            $table->longText('schedule')->nullable();
            $table->string('status');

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
        Schema::dropIfExists('groups');
    }
};
