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
        Schema::create('schedule_requests', function (Blueprint $table) {
            $table->increments('id');
            
            $table->unsignedBigInteger('student_id')->nullable();
            $table->foreign('student_id')->references('id')->on('family_members')->onDelete('SET NULL');

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('students')->onDelete('SET NULL');

            $table->longText('members');
            $table->longText('members_accepted')->nullable();
            $table->longText('message')->nullable();
            $table->string('course_id');
            $table->string('duration')->nullable();
            $table->date('date')->nullable();
            $table->time('time')->nullable();
            $table->date('start_date')->nullable();
            $table->string('total_hours')->nullable();
            $table->longText('schedule')->nullable();
            $table->string('accountant_statment'); 
            $table->string('status')->default('1');  # 1-> Open # 2 ->close
            $table->string('type'); # 1-> class # 2->trial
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
        Schema::dropIfExists('schedule_requests');
    }
};
