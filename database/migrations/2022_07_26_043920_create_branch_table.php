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
        Schema::create('branch', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('website')->nullable()->default(NULL);
            $table->string('invoice')->nullable()->default(NULL);
            $table->string('agent')->nullable()->default(NULL);
            $table->string('street');
            $table->string('subrub');
            $table->string('state');
            $table->string('postcode');
            $table->string('country');
            $table->string('addedby');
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
        Schema::dropIfExists('Branch');
    }
};
