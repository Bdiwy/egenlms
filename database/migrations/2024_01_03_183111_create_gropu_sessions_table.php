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
        Schema::create('gropu_sessions', function (Blueprint $table) {
            $table->id();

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

            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('SET NULL');
            
            $table->string('class_status')->nullable();
            $table->unsignedBigInteger('accounting_statement');



            $table->unsignedBigInteger('active_course_id')->nullable();
            $table->foreign('active_course_id')->references('id')->on('courses')->onDelete('SET NULL');


            $table->longText('summary')->nullable();
            $table->string('homework')->nullable();
            $table->string('note')->nullable();
            $table->string('files')->nullable();
            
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
        Schema::dropIfExists('gropu_sessions');
    }
};
