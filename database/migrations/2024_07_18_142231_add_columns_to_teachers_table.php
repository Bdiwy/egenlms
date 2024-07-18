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
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('cv_file')->nullable();
            $table->string('cv_certificates')->nullable();
            $table->json('course_id')->nullable();
            $table->json('level')->nullable();
            $table->json('age_student')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('teachers', function (Blueprint $table) {
            $table->dropColumn(['cv_file', 'cv_certificates', 'course_id', 'level', 'age_student']);
        });
    }
};
