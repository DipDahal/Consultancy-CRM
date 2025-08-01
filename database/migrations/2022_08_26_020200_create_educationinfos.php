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
        Schema::create('educationinfos', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->integer('clientId')->nullable();
            $table->string('userName')->nullable();
            $table ->string('eduUnivName')->nullable();
            $table ->string('eduDegree')->nullable();
            $table ->string('eduDegreeName')->nullable();
            $table ->string('eduYearFrom')->nullable();
            $table ->string('eduYearTo')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('educationinfos');
    }
};
