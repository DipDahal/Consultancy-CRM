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
        Schema::create('college_payments', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('agencyId');
            $table->string('userName');
            $table->integer('clientId');
            $table->integer('instituteId');
            $table->integer('applicationId');
            $table->string('applications')->nullable();
            $table->string('invoiceId')->default('Uninvoiced');
            $table->string('paymentDate')->nullable();
            $table ->string('paymentAmount')->nullable();
            $table ->string('paymentMethod')->nullable();
            $table ->string('paymentType')->nullable();
            $table ->string('paymentDescription')->nullable();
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
        Schema::dropIfExists('college_payments');
    }
};
