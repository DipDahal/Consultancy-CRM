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
        Schema::create('agent', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->integer('commission');
            $table->string('website')->nullable()->default(null);
            $table->string('invoice')->nullable()->default(null);
            $table->string('branch');
            $table->string('street');
            $table->string('subrub');
            $table->string('state');
            $table->string('postcode');
            $table->string('country');
            $table->string('addedBy');
            $table->string('linkeduser')->nullable()->default(null);
            $table->longText('description')->nullable()->default(null);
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
        Schema::dropIfExists('agent');
    }
};
