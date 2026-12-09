<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('type_frais_scolaires', function (Blueprint $table) {
            $table->id();

            // Nom du frais : minerval, inscription, examen, etc.
            $table->string('nom')->unique();

            // Description facultative
            $table->text('description')->nullable();

            // Indique si ce type de frais est actif
            $table->boolean('statut')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('type_frais_scolaires');
    }
};
