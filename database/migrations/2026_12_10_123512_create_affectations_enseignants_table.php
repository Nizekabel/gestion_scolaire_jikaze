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
        Schema::create('affectations_enseignants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('classe_id')
                ->constrained('classes')
                ->cascadeOnDelete();
            $table->foreignId('matiere_id')
                ->constrained('matieres')
                ->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'classe_id', 'matiere_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affectations_enseignants');
    }
};
