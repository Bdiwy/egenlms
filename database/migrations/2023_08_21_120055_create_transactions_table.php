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
        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('head');
            $table->longText('description')->nullable();
            $table->float('basic');
            $table->float('additional')->default(0);
            $table->float('taxes')->default(0);
            $table->float('total');
            $table->string('currancy');
            $table->string('getway');
            $table->string('transaction_id');
            $table->string('type');
            $table->string('invoice_id')->nullable();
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
        Schema::dropIfExists('transactions');
    }
};
