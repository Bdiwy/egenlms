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
        Schema::create('students', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('user_name')->unique();

            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->unique();
            $table->string('alt_phone')->nullable();

            $table->rememberToken();

            $table->unsignedBigInteger('age')->nullable();
            $table->string('gender')->nullable();
            $table->string('image')->nullable();
            $table->string('status');


            $table->string('country');
            $table->string('city');
            $table->string('timezone'); # php timezone Africa/cairo
            $table->string('timezone_diff'); # diff.. time form UTC time (must add diff time from localtime)

            $table->string('payment_method')->nullable(); # get methods from payment_mode table
            $table->string('invoice_type')->nullable(); # 1=> Non-Recurring & 2=> Recurring;
            $table->string('currency')->nullable();
            $table->string('hour_rate')->nullable();
            $table->string('total_hour')->nullable();

//            $table->string('trial_date')->nullable();
//            $table->date('course_date')->nullable();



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
        Schema::dropIfExists('students');
    }
};
