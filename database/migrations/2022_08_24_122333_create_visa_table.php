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
        Schema::create('visa', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->integer('clientId');
            $table->integer('visaType');
            $table->integer('immigrationFee');
            $table->integer('serviceCharge');
            $table->integer('dependent')->nullable()->default(null);
            $table->string('Notes')->nullable()->default(null);
            $table->string('checklist')->nullable()->default(null);
            $table->integer('stage');
            $table->string('trn')->nullable()->default(null);
            $table->string('assignUser')->nullable()->default(null);
            $table->date('expiry')->nullable()->default(null);
            $table->date('final')->nullable()->default(null);
            $table->date('appliedDate')->nullable()->default(null);
            $table->date('grantedDate')->nullable()->default(null);
            $table->date('openedDate')->nullable()->default(null);
            $table->string('added');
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
        Schema::dropIfExists('visa');
    }
};
