<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('otphistories', function (Blueprint $table) {
            $table->id();

            $table->string('panel');
            $table->string('details');
            $table->bigInteger('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('otp');
            $table->string('uuid');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otphistories');
    }
};
