<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agency', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('shortName');
            $table->string('domain');
            $table->string('ABN');
            $table->string('email');
            $table->string('phone');
            $table->string('website')->nullable()->default(null);
            $table->string('street');
            $table->string('subrub');
            $table->string('state');
            $table->string('postcode');
            $table->string('country');
            $table->string('logo')->nullable()->default(null);
            $table->longText('companyDescription')->nullable()->default(null);
            $table->integer('userLimit');
            $table->string('auth_token');
            $table->string('Invoice')->nullable()->default(null);
            $table->integer('status');
            $table->integer('subscription');
            $table->date('subscriptionDate')->default(Carbon::now()->format('Y-m-d'));
            $table->date('endDate');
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
        Schema::dropIfExists('agency');
    }
};
