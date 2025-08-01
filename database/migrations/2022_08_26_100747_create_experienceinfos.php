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
        Schema::create('experienceinfos', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->integer('clientId')->nullable();
            $table->string('userName')->nullable();
            $table ->string('expOrgName')->nullable();
            $table ->string('expOrgPosition')->nullable();
            $table ->string('expJoinDate')->nullable();
            $table ->string('expFinishDate')->nullable();
            $table->timestamp('email_verified_at')->nullable();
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
        Schema::dropIfExists('experienceinfos');
    }
};
