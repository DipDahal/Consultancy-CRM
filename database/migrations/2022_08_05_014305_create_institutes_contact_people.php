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
        Schema::create('institutes_contact_people', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->string('instituteId');
            $table->string('name');
            $table->string('position');
            $table->string('phoneOne');
            $table->string('phoneTwo')->nullable();
            $table->string('email');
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
        Schema::dropIfExists('institutes_contact_people');
    }
};
