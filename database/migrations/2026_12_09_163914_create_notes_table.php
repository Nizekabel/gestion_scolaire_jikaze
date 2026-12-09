<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('evaluation_id')
                ->constrained('evaluations')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->foreignId('inscription_id')
                ->constrained('inscriptions')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->decimal('note', 5, 2);

            $table->text('observation')->nullable();

            $table->timestamps();

            $table->unique(['evaluation_id', 'inscription_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
