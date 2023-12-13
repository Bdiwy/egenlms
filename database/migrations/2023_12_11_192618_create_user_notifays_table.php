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
        Schema::create('user_notifays', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('user_id'); 
            $table->integer('user_type'); # 1-> student | 2-> teacher
            $table->integer('type'); # 1-> invoice | 2-> reminder | 3-> class
            $table->integer('seen'); # 0-> unseen | 1-> seen
            
            $table->unsignedBigInteger('class_id')->nullable();
            $table->foreign('class_id')->references('id')->on('member_course_details')->onDelete('cascade');

            $table->longText('text'); 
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
        Schema::dropIfExists('user_notifays');
    }
};
