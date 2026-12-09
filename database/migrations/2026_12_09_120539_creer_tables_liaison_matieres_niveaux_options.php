<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Matières communes à un niveau scolaire
        Schema::create('matiere_niveau', function (Blueprint $table) {
            $table->id();

            $table->foreignId('matiere_id')
                ->constrained('matieres')
                ->cascadeOnDelete();

            $table->foreignId('niveau_id')
                ->constrained('niveaux')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['matiere_id', 'niveau_id']);
        });

        // Matières propres à une option
        Schema::create('matiere_option', function (Blueprint $table) {
            $table->id();

            $table->foreignId('matiere_id')
                ->constrained('matieres')
                ->cascadeOnDelete();

            $table->foreignId('option_id')
                ->constrained('options')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['matiere_id', 'option_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matiere_option');
        Schema::dropIfExists('matiere_niveau');
    }
};
