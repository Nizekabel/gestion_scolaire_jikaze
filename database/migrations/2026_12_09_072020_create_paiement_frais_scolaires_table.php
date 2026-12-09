<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paiement_frais_scolaires', function (Blueprint $table) {
            $table->id();

            // Inscription annuelle de l'élève
            $table->foreignId('inscription_id')
                ->constrained('inscriptions')
                ->restrictOnDelete();

            // Tarif scolaire concerné
            $table->foreignId('tarif_frais_scolaire_id')
                ->constrained('tarif_frais_scolaires')
                ->restrictOnDelete();

            // Informations sur le paiement
            $table->string('numero_recu')->unique();
            $table->date('date_paiement');
            $table->decimal('montant_paye', 12, 2);
            $table->string('devise', 3)->default('CDF');

            // Mode de paiement
            $table->string('mode_paiement');

            // Référence éventuelle de la transaction
            $table->string('reference_transaction')->nullable();

            // Observation
            $table->text('observation')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiement_frais_scolaires');
    }
};
