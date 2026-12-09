<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eleves', function (Blueprint $table) {
            $table->id();

            // Matricule unique de l'élève
            $table->string('matricule')->unique();

            // Informations personnelles
            $table->string('nom');
            $table->string('postnom')->nullable();
            $table->string('prenom');
            $table->date('date_naissance')->nullable();
            $table->string('lieu_naissance')->nullable();
            $table->enum('sexe', ['M', 'F']);

            // Coordonnées
            $table->string('adresse')->nullable();
            $table->string('telephone')->nullable();

            // Informations sur les parents
            $table->string('nom_pere')->nullable();
            $table->string('nom_mere')->nullable();
            $table->string('telephone_parent')->nullable();

            // Classe actuelle de l'élève
            $table->foreignId('classe_id')
                ->constrained('classes')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Statut de l'élève
            $table->boolean('statut')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eleves');
    }
};
