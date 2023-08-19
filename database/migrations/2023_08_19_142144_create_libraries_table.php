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
        Schema::create('libraries', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->string('type'); # 1->category, 2->material
            $table->string('downloads')->default('0');
            $table->string('views')->default('0');
            $table->string('status')->default('1'); # 1->public, 2->only studentes, 3->only me
            $table->string('category_id')->nullable();
            $table->string('kind'); # 1-> files, 2->videos, 3->images, 4->audio, 5->links
            $table->string('user_id');
            $table->string('publish_by')->default('1'); # 1-> admin, 2->teacher
            $table->string('approve')->default('1'); # 0->painding, 1-> approved, 2->rejected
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
        Schema::dropIfExists('libraries');
    }
};
