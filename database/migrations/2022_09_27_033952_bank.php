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
        Schema::create('bankDetails', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->integer('type');
            $table->string('name')->nullable()->default(null);
            $table->string('accnumber')->nullable()->default(null);
            $table->string('accname')->nullable()->default(null);
            $table->string('bsb')->nullable()->default(null);
            $table->longText('description')->nullable()->default(null);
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
        Schema::dropIfExists('bankDetails');
    }
};
