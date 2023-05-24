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
        Schema::create('member_course_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('day')->nullable();
            // $table->string('to_date')->nullable();
            $table->date('date')->nullable();
            $table->time('time')->nullable();
            $table->integer('duration')->nullable();
            $table->string('status')->nullable();
            $table->string('type')->nullable();
            // foreignKeys
            $table->unsignedBigInteger('member_course_id');
            $table->foreign('member_course_id')->references('id')->on('member_courses')->onDelete('cascade');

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
        Schema::dropIfExists('member_course_details');
    }
};
