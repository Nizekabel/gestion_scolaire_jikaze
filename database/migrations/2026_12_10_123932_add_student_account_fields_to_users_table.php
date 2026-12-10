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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('eleve_id')
                ->nullable()
                ->unique()
                ->after('role')
                ->constrained('eleves')
                ->nullOnDelete();
            $table->boolean('must_change_password')
                ->default(false)
                ->after('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['eleve_id']);
            $table->dropUnique(['eleve_id']);
            $table->dropColumn(['eleve_id', 'must_change_password']);
        });
    }
};
