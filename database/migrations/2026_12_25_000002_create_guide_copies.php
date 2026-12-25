<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Prompts copiados con el botón de las guías, en contadores diarios por guía
 * (App\Support\GuideCopies). No guarda qué prompt es ni quién lo copia.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_copies', function (Blueprint $table) {
            $table->id();
            $table->date('day');
            $table->string('guide', 150);
            $table->unsignedInteger('hits')->default(0);

            $table->unique(['day', 'guide']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_copies');
    }
};
