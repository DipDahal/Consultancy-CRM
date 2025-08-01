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
        Schema::create('personal_infos', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->integer('clientId')->nullable();
            $table->string('userName')->nullable();
            $table ->string('passportNo')->nullable();
            $table ->string('passportExpire')->nullable();
            $table ->string('phone2')->nullable();
            $table ->string('nationality')->nullable();
            $table ->string('religion')->nullable();
            $table ->string('maritalStatus')->nullable();
            $table ->string('empOfSpouse')->nullable();
            $table ->string('noOfChildren')->nullable();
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
        Schema::dropIfExists('personal_infos');
    }
};
