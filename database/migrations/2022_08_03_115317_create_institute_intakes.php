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
        Schema::create('institute_intakes', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->string('institueId');
            $table->string('intakeDate');
            $table->string('description')->nullable()->default(null);
            $table->string('mergeIntake')->nullable()->default(null);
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
        Schema::dropIfExists('institute_intakes');
    }
};
