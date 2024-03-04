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
        Schema::create('conflicts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conflicting_member_course_id')->constrained('member_courses'); // course which will conflict soon
            $table->foreignId('existing_member_course_id')->constrained('member_courses'); // existing course
            $table->unsignedTinyInteger('day');
            $table->unsignedBigInteger('user_id')->default(0);
            $table->dateTime('teacher_time'); // the new time at which the conflict will happen
            $table->dateTime('conflict_date'); // next transition date
            $table->unsignedTinyInteger('status')->default(0); // 0 -> Not Resolved | 1 -> Resolved | 2 -> Ignored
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
        Schema::dropIfExists('conflicts');
    }
};
