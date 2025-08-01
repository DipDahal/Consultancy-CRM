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
        Schema::create('agent_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('agencyId');
            $table->string('userName');
            $table->integer('clientId');
            $table->integer('invoiceId');
            $table->integer('applicationId');
            $table->string('applications')->nullable();
            $table->date('invoiceDate')->nullable();
            $table->integer('tution')->default(0.0)->nullable();
            $table->string('description')->nullable();
            $table->integer('commissionPercent')->default(0)->nullable();
            $table->integer('commissionAmount')->default(0.0)->nullable();
            $table->integer('commissionGST')->default(0.0)->nullable();
            $table->date('dueDate')->nullable();
            $table->integer('outstandingAmount')->default(0.0)->nullable();
            $table ->string('status')->default('Outstanding');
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
        Schema::dropIfExists('agent_invoices');
    }
};
