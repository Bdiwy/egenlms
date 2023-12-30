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
                // Change column from NOT NULL to NULL
            $table->string('zoom_email')->nullable()->change();
            $table->string('zoom_password')->nullable()->change();
            $table->string('zoom_meeting_link')->nullable()->change();
            $table->string('group_id')->nullable()->change();

        });
        Schema::table('students', function (Blueprint $table) {
                // Change column from NOT NULL to NULL
            $table->string('group_id')->nullable()->change();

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
            //
        });
    }
};
