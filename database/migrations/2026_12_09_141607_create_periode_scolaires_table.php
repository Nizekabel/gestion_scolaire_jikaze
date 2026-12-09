<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periode_scolaires', function (Blueprint $table) {
            $table->id();

            // Année scolaire à laquelle appartient la période
            $table->foreignId('annee_scolaire_id')
                ->constrained('annee_scolaires')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Numéro de la période : 1, 2, 3 ou 4
            $table->unsignedTinyInteger('numero');

            // Semestre : 1 ou 2
            $table->unsignedTinyInteger('semestre');

            // Exemple : Première période
            $table->string('nom');

            $table->date('date_debut');
            $table->date('date_fin');

            $table->boolean('statut')->default(true);

            $table->timestamps();

            // Une seule période portant ce numéro par année scolaire
            $table->unique(['annee_scolaire_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periode_scolaires');
    }
};
