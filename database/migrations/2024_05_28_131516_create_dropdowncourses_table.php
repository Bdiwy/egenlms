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
        Schema::create('dropdowncourses', function (Blueprint $table) {
            $table->id();
            $table->boolean('columnstudent1')->default(0);
            $table->boolean('columnstudent2')->default(0);
            $table->boolean('columnstudent3')->default(0);
            $table->boolean('columnstudent4')->default(0);
            $table->boolean('columnstudent5')->default(0);
            $table->boolean('columnteacher1')->default(0);
            $table->boolean('columnteacher2')->default(0);
            $table->boolean('columnteacher3')->default(0);
            $table->boolean('columnteacher4')->default(0);
            $table->boolean('columnteacher5')->default(0);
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
        Schema::dropIfExists('dropdowncourses');
    }
};
