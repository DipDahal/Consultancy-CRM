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
        Schema::create('institute_cources', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->string('instituteId');
            $table->string('courseName');
            $table->string('level');
            $table->string('tutionFee');
            $table->string('feeForCoe');
            $table->string('commission');
            $table->string('mergeCourse')->nullable()->default(null);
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
        Schema::dropIfExists('institute_cources');
    }
};
