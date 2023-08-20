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
        Schema::create('cancel_requests', function (Blueprint $table) {
            $table->increments('id');
            $table->string('class_id');
            $table->string('user_id');
            $table->string('status'); # 0 -> painding # 1-> accepted # 2-> rejected
            $table->string('type'); # 1 ->auto makup # 2-> resqudual
            $table->date('date')->nullable(); 
            $table->time('time')->nullable();
            $table->string('timezone'); # sender timezone
            $table->string('admin_id')->nullable();
            $table->string('user_type'); # 1-> student # 2-> teacher
            $table->longText('message')->nullable(); # 1-> student # 2-> teacher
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
        Schema::dropIfExists('cancel_requests');
    }
};
