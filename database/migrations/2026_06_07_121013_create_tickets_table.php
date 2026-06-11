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
        Schema::create('tickets', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('location_id');
            $table->unsignedSmallInteger('amount_requested');
            $table->boolean('bearers_shoulder')->default(false);
            $table->string('gender_preference')->nullable();
            $table->dateTime('datetime_start');
            $table->dateTime('datetime_end');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
