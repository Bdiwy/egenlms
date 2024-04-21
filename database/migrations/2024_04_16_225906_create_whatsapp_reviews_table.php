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
        Schema::create('whatsapp_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // course which will conflict soon
            $table->unsignedTinyInteger('user_type'); // 0 => student | 1 => teacher | 2 => management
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
        //
    }
};
