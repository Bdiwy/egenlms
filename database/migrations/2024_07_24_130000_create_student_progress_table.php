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
        Schema::create('student_progress', function (Blueprint $table) {
            $table->id();
            $table->text('achievements')->nullable();
            $table->string('learning_progress');
            $table->string('focus');
            $table->string('homework_completion');
            $table->string('punctuality');
            $table->string('rescheduled_sessions');
            $table->text('additional_support')->nullable();
            $table->text('learning_objectives')->nullable();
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
        Schema::dropIfExists('student_progress');
    }
};
