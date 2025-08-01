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
        Schema::create('quotes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sno');
            $table->integer('agencyId');
            $table->string('userName');
            $table->integer('clientId');
            $table->integer('invoiceId');
            $table->string('description')->nullable();
            $table ->string('invoiceDate')->nullable();
            $table ->date('dueDate')->nullable();
            $table ->string('Amount')->nullable();
            $table ->string('GST')->nullable();
            $table ->string('subTotal')->nullable();
            $table ->string('gstTotal')->nullable();
            $table ->string('finalTotal')->nullable();
            $table ->string('notes')->nullable();
            $table ->string('stage')->default('New');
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
        Schema::dropIfExists('quotes');
    }
};
