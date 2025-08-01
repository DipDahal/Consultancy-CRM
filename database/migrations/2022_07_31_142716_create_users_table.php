<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use phpDocumentor\Reflection\Types\Nullable;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->integer('agencyId');
            $table->integer('userid');
            $table->string('firstName');
            $table->string('middleName')->nullable();
            $table->string('lastName');
            $table->string('userName');
            $table->string('password');
            $table->string('email');
            $table->string('replyEmail')->nullable()->default(null);
            $table ->string('sex')->nullable();
            $table->string('userType');
            $table ->string('street')->nullable()->default(null);
            $table ->string('district')->nullable()->default(null);
            $table ->string('state')->nullable()->default(null);
            $table ->string('postCode')->nullable()->default(null);
            $table ->string('primaryBranch')->nullable();
            $table ->string('secondaryBranch')->nullable()->default(null);
            $table ->string('country')->nullable()->default(null);
            $table ->string('avatar')->default('default.jpg');
            $table ->string('phoneNumber')->nullable()->default(null);
              $table ->string('session_id')->nullable()->default(null);
            $table ->longText('signature')->nullable()->default(null);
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
        Schema::dropIfExists('users');
    }
};
