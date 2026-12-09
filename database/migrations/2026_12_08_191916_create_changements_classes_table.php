<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('changements_classes', function (Blueprint $table) {
            $table->id();

            // Élève concerné
            $table->foreignId('eleve_id')
                ->constrained('eleves')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Année scolaire concernée
            $table->foreignId('annee_scolaire_id')
                ->constrained('annee_scolaires')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Ancienne classe
            $table->foreignId('ancienne_classe_id')
                ->constrained('classes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Nouvelle classe
            $table->foreignId('nouvelle_classe_id')
                ->constrained('classes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Date effective du changement
            $table->date('date_changement');

            // Motif du changement
            $table->text('motif')->nullable();

            // Utilisateur ayant effectué le changement
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('changements_classes');
    }
};
