<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif_frais_scolaires', function (Blueprint $table) {
            $table->id();

            $table->foreignId('type_frais_scolaire_id')
                ->constrained('type_frais_scolaires')
                ->restrictOnDelete();

            $table->foreignId('classe_id')
                ->constrained('classes')
                ->restrictOnDelete();

            $table->foreignId('annee_scolaire_id')
                ->constrained('annee_scolaires')
                ->restrictOnDelete();

            $table->decimal('montant', 12, 2);
            $table->string('devise', 3)->default('CDF');

            $table->string('periodicite')->default('annuelle');

            $table->text('reference_officielle')->nullable();
            $table->date('date_reference')->nullable();

            $table->boolean('statut')->default(true);

            $table->timestamps();

            $table->unique([
                'type_frais_scolaire_id',
                'classe_id',
                'annee_scolaire_id',
            ], 'tarif_frais_classe_annee_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif_frais_scolaires');
    }
};
