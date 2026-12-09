
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id();

            // Élève concerné par l'inscription
            $table->foreignId('eleve_id')
                ->constrained('eleves')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Classe fréquentée pendant cette année
            $table->foreignId('classe_id')
                ->constrained('classes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Année scolaire concernée
            $table->foreignId('annee_scolaire_id')
                ->constrained('annee_scolaires')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->date('date_inscription');

            // Empêche deux inscriptions du même élève
            // pour une même année scolaire
            $table->unique(
                ['eleve_id', 'annee_scolaire_id'],
                'inscriptions_eleve_annee_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
