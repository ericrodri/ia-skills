<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

/**
 * Fichas que se sirven con <meta name="googlebot" content="noindex, follow">.
 *
 * Desde el 14-12-2026 Google rebajó todo el sitio (-95 % en fichas, guías y
 * profesiones a la vez). De las 6.950 fichas publicadas, unas 5.300 se crearon
 * en tres semanas de septiembre y casi ninguna ha tenido una visita. Se sacan
 * de Google solo esas; siguen en la web, en Bing y para los asistentes de IA.
 * El criterio está en App\Console\Commands\SkillGoogleIndexCommand.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            $table->boolean('google_noindex')->default(false);
        });

        // Una sola vez, al desplegar: así no hace falta tocar el servidor a mano.
        Artisan::call('skills:google-index', ['--apply' => true]);
    }

    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            $table->dropColumn('google_noindex');
        });
    }
};
