<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('member_course_details', function (Blueprint $table) {
            $table->after('teacher_time',function($table){
                $table->integer('reschedual_from')->nullable();
            });
            $table->after('status',function($table){
                $table->integer('re_status')->nullable();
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
        Schema::table('member_course_details', function (Blueprint $table) {
            //
        });
    }
};
