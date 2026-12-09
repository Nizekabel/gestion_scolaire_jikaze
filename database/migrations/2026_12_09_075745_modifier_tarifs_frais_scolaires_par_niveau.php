<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Vérifier qu'aucun paiement n'existe.
        if (DB::table('paiement_frais_scolaires')->exists()) {
            throw new RuntimeException(
                'Impossible de modifier les tarifs : des paiements existent déjà.'
            );
        }

        // Supprimer les anciens tarifs de test.
        DB::table('tarif_frais_scolaires')->delete();

        // 1. Retirer temporairement la clé étrangère du type de frais.
        Schema::table('tarif_frais_scolaires', function (Blueprint $table) {
            $table->dropForeign(['type_frais_scolaire_id']);
        });

        // 2. Supprimer l'ancien index unique.
        Schema::table('tarif_frais_scolaires', function (Blueprint $table) {
            $table->dropUnique('tarif_frais_classe_annee_unique');
        });

        // 3. Supprimer l'ancien index de classe.
        Schema::table('tarif_frais_scolaires', function (Blueprint $table) {
            $table->dropIndex('tarif_frais_scolaires_classe_id_foreign');
        });

        // 4. Supprimer le champ classe_id.
        Schema::table('tarif_frais_scolaires', function (Blueprint $table) {
            $table->dropColumn('classe_id');
        });

        // 5. Ajouter le champ niveau_id et le nouvel index unique.
        Schema::table('tarif_frais_scolaires', function (Blueprint $table) {
            $table->foreignId('niveau_id')
                ->after('type_frais_scolaire_id')
                ->constrained('niveaux')
                ->restrictOnDelete();

            $table->unique([
                'type_frais_scolaire_id',
                'niveau_id',
                'annee_scolaire_id',
            ], 'tarif_frais_niveau_annee_unique');

            // Rétablir la clé étrangère du type de frais.
            $table->foreign('type_frais_scolaire_id')
                ->references('id')
                ->on('type_frais_scolaires');
        });
    }

    public function down(): void
    {
        Schema::table('tarif_frais_scolaires', function (Blueprint $table) {
            $table->dropForeign(['niveau_id']);
            $table->dropForeign(['type_frais_scolaire_id']);
            $table->dropUnique('tarif_frais_niveau_annee_unique');
            $table->dropColumn('niveau_id');
        });

        Schema::table('tarif_frais_scolaires', function (Blueprint $table) {
            $table->foreignId('classe_id')
                ->after('type_frais_scolaire_id')
                ->constrained('classes')
                ->restrictOnDelete();

            $table->unique([
                'type_frais_scolaire_id',
                'classe_id',
                'annee_scolaire_id',
            ], 'tarif_frais_classe_annee_unique');

            $table->foreign('type_frais_scolaire_id')
                ->references('id')
                ->on('type_frais_scolaires');
        });
    }
};
