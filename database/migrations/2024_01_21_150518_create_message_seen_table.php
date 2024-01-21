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
        Schema::create('message_seen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('messaeg_id')->nullable();
            $table->foreign('messaeg_id')->references('id')->on('chat_message')->onDelete('cascade');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('students')->onDelete('cascade');
            $table->enum('status', [1, 2])->default(2); // 1 seen , 2 don't seen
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
        Schema::dropIfExists('message_seen');
    }
};
