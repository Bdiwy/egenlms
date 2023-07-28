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
        Schema::table('trials', function (Blueprint $table) {
            $table->after('id', function ($table) {
                $table->dropColumn('date');
                $table->dropColumn('time');
                $table->date('admin_date');
                $table->date('teacher_date');
                $table->date('student_date');
                $table->time('admin_time');
                $table->time('teacher_time');
                $table->time('student_time');
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->foreign('admin_id')->references('id')->on('admins')->onDelete('SET NULL');
            });

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('trials', function (Blueprint $table) {
            //
        });
    }
};
