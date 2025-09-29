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
        Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name')->nullable(); // Nom de l'utilisateur (ajouté après inscription)
        $table->string('email')->unique(); // Email utilisé pour l'identification
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    // public function down(): void
    // {
    //     Schema::dropIfExists('users');
    //     Schema::dropIfExists('password_reset_tokens');
    //     Schema::dropIfExists('sessions');
    // }
};
