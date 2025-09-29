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
        Schema::create('options', function (Blueprint $table) {
            $table->id();
            $table->string('text'); // Texte de la proposition
            $table->boolean('is_correct')->default(false); // Est-ce la bonne réponse ?
            $table->foreignId('question_id')->constrained()->onDelete('cascade'); // Question associée
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    // public function down(): void
    // {
    //     Schema::dropIfExists('options');
    // }
};
