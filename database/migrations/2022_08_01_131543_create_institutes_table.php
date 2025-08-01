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
        Schema::create('institutes', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->string('name');
            $table->string('shortName')->nullable()->default(null);
            $table->string('email')->unique();
            $table->string('website')->nullable()->default(null);
            $table->string('phoneNumber');
            $table->string('invoiceTo')->nullable()->default(null);
            $table->string('addedBy');
            $table->string('superAgent')->nullable()->default(null);
            $table->string('assessmentLevel')->nullable()->default(null);
            $table->longText('turnAroundTime')->nullable()->default(null);
            $table->longText('documentsRequirement')->nullable()->default(null);
            $table->longText('minimumRequirement')->nullable()->default(null);
            $table->longText('lodgementRequirement')->nullable()->default(null);
            $table->longText('commissionProcessing')->nullable()->default(null);
            $table->longText('otherNotes')->nullable()->default(null);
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
        Schema::dropIfExists('institutes');
    }
};
