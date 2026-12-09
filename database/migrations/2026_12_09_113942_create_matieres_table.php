<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matieres', function (Blueprint $table) {
            $table->id();

            // Code unique de la matière
            $table->string('code')->unique();

            // Nom de la matière
            $table->string('nom');

            // Description facultative
            $table->text('description')->nullable();

            // Statut actif ou inactif
            $table->boolean('statut')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matieres');
    }
};
