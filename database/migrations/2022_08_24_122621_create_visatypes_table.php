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
        Schema::create('visatypes', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->string('type');
            $table->string('class');
            $table->integer('ImmigrationFee');
            $table->integer('serviceFee');
            $table->string('checklist');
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
        Schema::dropIfExists('visatypes');
    }
};
