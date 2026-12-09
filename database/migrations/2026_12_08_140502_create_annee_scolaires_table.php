<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Créer la table des années scolaires.
     */
    public function up(): void
    {
        Schema::create('annee_scolaires', function (Blueprint $table) {
            $table->id();

            // Exemple : 2026-2027
            $table->string('nom')->unique();

            // Date de début de l'année scolaire
            $table->date('date_debut');

            // Date de fin de l'année scolaire
            $table->date('date_fin');

            // Indique si cette année scolaire est en cours
            $table->boolean('statut')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Supprimer la table en cas de retour de migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('annee_scolaires');
    }
};
