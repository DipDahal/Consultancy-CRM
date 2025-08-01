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
        Schema::create('institute_requirements', function (Blueprint $table) {
           $table->id();
           $table->integer('agencyId');
           $table->integer('instituteId');
            $table->string('turnAroundTime')->nullable();
            $table->string('documentsRequirement')->nullable();
            $table->string('minimumRequirement')->nullable();
            $table->string('lodgementRequirement')->nullable();
            $table->string('commissionRequirement')->nullable();
            $table ->string('otherNotes')->nullable();;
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
        Schema::dropIfExists('institute_requirements');
    }
};
