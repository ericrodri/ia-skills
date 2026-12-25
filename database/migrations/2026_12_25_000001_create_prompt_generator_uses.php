<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Botones pulsados en /generador-de-prompts, en contadores diarios por caso
 * (App\Support\PromptGenerator). No guarda lo que se escribe ni quién lo hace.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prompt_generator_uses', function (Blueprint $table) {
            $table->id();
            $table->date('day');
            $table->string('task', 40);
            $table->string('action', 20);
            $table->unsignedInteger('hits')->default(0);

            $table->unique(['day', 'task', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prompt_generator_uses');
    }
};
