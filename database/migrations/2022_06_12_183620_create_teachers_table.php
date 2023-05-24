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
        Schema::create('teachers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('user_name')->unique();

            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone');
            $table->string('alt_phone')->nullable();

            $table->rememberToken();


            $table->unsignedBigInteger('age')->nullable();
            $table->string('gender')->nullable();
            $table->string('image')->nullable();
            $table->string('status');

            $table->string('country');
            $table->string('city');
            $table->string('timezone');
            $table->string('timezone_diff');


            $table->string('currency')->nullable();
            $table->string('hour_rate')->nullable();

            $table->string('zoom_email');
            $table->string('zoom_password');
            $table->string('zoom_meeting_link');


            $table->string('api_token')->nullable();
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
        Schema::dropIfExists('teachers');
    }
};
