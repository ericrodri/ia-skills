<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Si las cuentas vuelven (App\Support\AccountActivity) y el pack de
 * bienvenida (App\Support\WelcomePack). Hasta el 30-11-2026 no había forma de
 * saber si alguien usaba su cuenta después de crearla.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_seen_at')->nullable();
            // Días distintos con actividad: 2 o más = ha vuelto otro día.
            $table->unsignedInteger('seen_days')->default(0);
            // Pack que encaja con lo que miraba al registrarse ("pack:…" o "tema:…").
            $table->string('signup_pack')->nullable();
            $table->timestamp('welcome_sent_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_seen_at', 'seen_days', 'signup_pack', 'welcome_sent_at']);
        });
    }
};
