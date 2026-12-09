<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

public function up(): void
{
    Schema::create('classes', function (Blueprint $table) {
        $table->id();

        $table->foreignId('niveau_id')
              ->constrained('niveaux')
              ->cascadeOnUpdate()
              ->restrictOnDelete();

        $table->foreignId('option_id')
              ->nullable()
              ->constrained('options')
              ->cascadeOnUpdate()
              ->restrictOnDelete();

        $table->string('nom');

        $table->text('description')->nullable();

        $table->boolean('statut')->default(true);

        $table->timestamps();

        $table->unique(['niveau_id', 'option_id', 'nom']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
