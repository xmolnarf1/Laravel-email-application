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
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained(); // Each contact belongs to a user
            $table->string('email')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->boolean('formal')->default(true); // True = "vykame" (formal), False = "tykame" (informal)
            $table->string('greeting')->nullable(); // Custom greeting (e.g., "Dear Mr. Smith")
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contacts');
    }
};
