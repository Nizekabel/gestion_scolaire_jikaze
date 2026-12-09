<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();

            // Liens avec les autres éléments scolaires
            $table->foreignId('periode_scolaire_id')
                ->constrained('periode_scolaires')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('classe_id')
                ->constrained('classes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('matiere_id')
                ->constrained('matieres')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Informations sur l'évaluation
            $table->string('titre');
            $table->string('type');
            $table->date('date_evaluation');
            $table->decimal('bareme', 5, 2)->default(20);
            $table->decimal('coefficient', 5, 2)->default(1);
            $table->boolean('statut')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
