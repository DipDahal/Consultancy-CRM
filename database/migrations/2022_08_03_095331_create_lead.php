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
        Schema::create('lead', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->integer('leadId');
            $table->string('userName');
            $table->string('firstName');
            $table->string('middleName')->nullable()->default(null);
            $table->string('lastName');
            $table ->string('sex');
            $table ->string('dateOfBirth')->nullable()->default(null);
            $table ->string('passportNo')->nullable()->default(null);
            $table ->string('phoneNumber');
            $table ->string('emailAddress');
            $table ->string('referredBy')->nullable()->default(null);
            $table ->string('branch');
            $table ->string('marketingManager')->nullable()->default(null);
            $table ->string('visaHold')->default('No');
            $table ->string('street')->nullable()->default(null);
            $table ->string('district')->nullable()->default(null);
            $table ->string('state')->nullable()->default(null);
            $table ->string('postCode')->nullable()->default(null);
            $table ->string('country')->nullable()->default(null);
            $table ->string('category')->nullable()->default(null);
            $table ->string('description')->nullable()->default(null);
            $table->string('Addedby')->nullable()->default(null);
            $table->string('assignedTo')->nullable()->default(null);
            $table->longText('Note')->nullable()->default(null);
            $table->dateTime('followup')->nullable()->default(null);
            $table->integer('status')->nullable()->default(null);
            $table->integer('active')->default('0');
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
        Schema::dropIfExists('lead');
    }
};
