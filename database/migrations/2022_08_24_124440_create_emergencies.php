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
        Schema::create('emergencies', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->integer('clientId')->nullable();
            $table->string('userName')->nullable();;
            $table ->string('emergencyPrimaryName')->nullable();
            $table ->string('emergencyPrimaryRel')->nullable();
            $table ->string('emergencyPrimaryPhone1')->nullable();
            $table ->string('emergencyPrimaryPhone2')->nullable();
            $table ->string('emergencySecName')->nullable();
            $table ->string('emergencySecRel')->nullable();
            $table ->string('emergencySecPhone1')->nullable();
            $table ->string('emergencySecPhone2')->nullable();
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
        Schema::dropIfExists('emergencies');
    }
};
