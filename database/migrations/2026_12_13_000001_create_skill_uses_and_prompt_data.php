<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fase 2 de las cuentas (13-12-2026): la cuenta sirve para lo que la gente ya
 * hace, que es copiar prompts. `skill_uses` es el historial de prompts usados
 * por cada cuenta, con los datos con que se rellenaron; `users.prompt_data`,
 * los datos habituales («Tipo de empresa», «Sector»…) que rellenan solos los
 * huecos de otras fichas (App\Support\MyPromptData).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skill_uses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('uses')->default(0);
            $table->timestamp('last_used_at')->nullable();
            // Hueco del prompt => lo que escribió (solo esta ficha).
            $table->json('values')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'skill_id']);
            $table->index(['user_id', 'last_used_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            // Etiqueta normalizada => valor, para rellenar otras fichas.
            $table->json('prompt_data')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skill_uses');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('prompt_data');
        });
    }
};
