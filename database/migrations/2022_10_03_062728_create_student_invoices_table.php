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
        Schema::create('student_invoices', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sno');
            $table->integer('agencyId');
            $table->string('userName');
            $table->integer('clientId');
            $table->integer('invoiceId');
            $table->integer('applicationId');
            $table->string('applications')->default('No Application');
            $table->string('description')->nullable();
            $table->date('invoiceDate')->nullable();
            $table->date('dueDate')->nullable();
            $table->string('Amount')->nullable();
            $table->string('GST')->nullable();
            $table->string('subTotal')->nullable();
            $table->string('gstTotal')->nullable();
            $table->string('finalTotal')->nullable();
            $table->string('outstandingAmount')->nullable();
            $table->string('status')->default('Outstanding');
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
        Schema::dropIfExists('student_invoices');
    }
};
