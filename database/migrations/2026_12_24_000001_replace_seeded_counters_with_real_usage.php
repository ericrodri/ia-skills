<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Quita los votos, guardados y visitas sembrados y ordena por uso real.
 *
 * Los seeders ponían cifras inventadas en casi todas las fichas: 317.725
 * votos (uno real), 129.645 guardados (26 reales) y 2,5 millones de vistas.
 * Los contadores pasan a decir lo que hay en sus tablas y `popularity`
 * (App\Support\Popularity) ocupa su lugar para ordenar.
 *
 * Los valores de antes se guardan en `skill_seeded_counters`, y down() los
 * devuelve. Esa tabla no la usa nadie más: se puede borrar cuando el cambio
 * esté asentado.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('skills', function (Blueprint $table) {
            $table->unsignedInteger('popularity')->default(0);
            $table->index(['status', 'popularity']);
            $table->index(['profession_id', 'status', 'popularity']);
        });

        Schema::create('skill_seeded_counters', function (Blueprint $table) {
            $table->unsignedBigInteger('skill_id')->primary();
            $table->integer('vote_score');
            $table->integer('saves_count');
            $table->integer('views_count');
        });

        DB::table('skill_seeded_counters')->insertUsing(
            ['skill_id', 'vote_score', 'saves_count', 'views_count'],
            DB::table('skills')->select('id', 'vote_score', 'saves_count', 'views_count'),
        );

        // Con DB::table no se mueve updated_at (fecha del sitemap).
        DB::table('skills')->update(['vote_score' => 0, 'saves_count' => 0, 'views_count' => 0]);

        foreach (DB::table('votes')->groupBy('skill_id')->select('skill_id')->selectRaw('sum(value) as n')->get() as $row) {
            DB::table('skills')->where('id', $row->skill_id)->update(['vote_score' => (int) $row->n]);
        }

        foreach (DB::table('saved_skills')->groupBy('skill_id')->select('skill_id')->selectRaw('count(*) as n')->get() as $row) {
            DB::table('skills')->where('id', $row->skill_id)->update(['saves_count' => (int) $row->n]);
        }

        // Vistas reales: las de la analítica propia, desde el 07-11-2026.
        $views = DB::table('page_views')->where('path', 'like', '/skills/%')
            ->groupBy('path')->select('path')->selectRaw('count(*) as n')->get();

        foreach ($views as $row) {
            DB::table('skills')->where('slug', substr($row->path, strlen('/skills/')))->update(['views_count' => (int) $row->n]);
        }

        Artisan::call('skills:popularity');
    }

    public function down(): void
    {
        foreach (['vote_score', 'saves_count', 'views_count'] as $column) {
            DB::statement("update skills set {$column} = (select c.{$column} from skill_seeded_counters c where c.skill_id = skills.id) where id in (select skill_id from skill_seeded_counters)");
        }

        Schema::dropIfExists('skill_seeded_counters');

        Schema::table('skills', function (Blueprint $table) {
            $table->dropIndex(['status', 'popularity']);
            $table->dropIndex(['profession_id', 'status', 'popularity']);
            $table->dropColumn('popularity');
        });
    }
};
