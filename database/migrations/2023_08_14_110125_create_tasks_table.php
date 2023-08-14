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
        Schema::create('tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');
            $table->longText('description');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('admins')->onDelete('SET NULL');

            $table->unsignedBigInteger('created_for')->nullable();
            $table->foreign('created_for')->references('id')->on('admins')->onDelete('SET NULL');

            $table->morphs('user');
            // $table->unsignedBigInteger('student_id')->nullable();
            // $table->foreign('student_id')->references('id')->on('students')->onDelete('SET NULL');

            $table->string('status')->default('0');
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
        Schema::dropIfExists('tasks');
    }
};
