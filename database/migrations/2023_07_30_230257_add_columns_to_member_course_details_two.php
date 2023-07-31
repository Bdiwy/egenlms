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
        Schema::table('member_course_details', function (Blueprint $table) {
            $table->after('member_course_id', function ($table) {
                $table->longText('summary')->nullable();
                $table->string('homework')->nullable();
                $table->string('note')->nullable();
                $table->string('files')->nullable();

                $table->datetime('notify_at')->nullable();
                $table->datetime('started_at')->nullable();
                $table->datetime('ended_at')->nullable();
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
