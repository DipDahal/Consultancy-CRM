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
        Schema::create('application', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->integer('clientId');
            $table->integer('instuteId');
            $table->string('course');
            $table->date('intake');
            $table->string('instituteLocation');
            $table->date('finishDate')->nullable()->default(null);
            $table->integer('tutionFee')->nullable()->default(null);
            $table->string('studentId')->nullable()->default(null);
            $table->integer('superAgent')->nullable()->default(null);
            $table->integer('subAgent')->nullable()->default(null);
            $table->string('assignUser')->nullable()->default(null);
            $table->string('added');
            $table->integer('stage');
            $table->string('checklist')->nullable()->default(null);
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
        Schema::dropIfExists('application');
    }
};
