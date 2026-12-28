<?php

namespace App\Console\Commands;

use App\Models\Skill;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/**
 * Decide qué fichas ve Google como indexables (skills.google_noindex).
 *
 * Contexto: el 14-12-2026 Google rebajó el sitio entero. La sospecha es el
 * contenido masivo: ~5.300 fichas creadas en septiembre de 2026 que casi nadie
 * visita. Se sacan de Google (solo Googlebot: Bing y los asistentes de IA las
 * siguen viendo, que es parte del modelo de negocio) las que no tienen ninguna
 * señal de valor. Una ficha se queda en Google si cumple cualquiera de estas:
 *
 *  - creada desde el 2026-10-01 (fichas hechas por demanda, una a una);
 *  - alguna visita con origen Google en la analítica propia;
 *  - al menos dos visitantes distintos, vengan de donde vengan;
 *  - alguna acción de uso real (copiar, abrir en una IA, rellenar…);
 *  - guardada por alguna cuenta;
 *  - enlazada desde una guía, una página editorial o con contenido propio
 *    en resources/data/skill-content.json.
 *
 * saves_count y vote_score no se miran: hasta el 24-12-2026 venían sembrados
 * en casi todas las fichas antiguas. Los guardados salen de su tabla.
 *
 *   php artisan skills:google-index                 (solo cuenta)
 *   php artisan skills:google-index --apply
 *   php artisan skills:google-index --apply --only-include   (solo devuelve fichas a Google)
 */
class SkillGoogleIndexCommand extends Command
{
    public const EDITORIAL_SINCE = '2026-10-01';

    /** Acciones que indican que alguien usó la ficha (no solo que la vio). */
    public const USE_ACTIONS = [
        'copiar', 'copiar_mano', 'copiar_en', 'copiar_todo', 'mano_todo', 'mano_es', 'mano_en',
        'mano_variante', 'mano_trozo', 'abrir_claude', 'abrir_chatgpt', 'abrir_gemini',
        'abrir_copilot', 'abrir_perplexity', 'abrir_opencode', 'rellenar', 'claude_code',
        'skill_md', 'mcp', 'terminal', 'comando', 'guardar_sin_cuenta',
    ];

    protected $signature = 'skills:google-index
        {--apply : Guardar los cambios; sin esta opción solo se cuentan}
        {--only-include : No sacar ninguna ficha nueva de Google, solo devolver las que ya cumplen}';

    protected $description = 'Marca con noindex para Googlebot las fichas sin ninguna señal de valor';

    public function handle(): int
    {
        $keep = $this->keepIds();
        $published = Skill::query()->where('status', 'published')->whereNull('access_token');

        $total = (clone $published)->count();
        $toExclude = (clone $published)->where('google_noindex', false)->whereNotIn('id', $keep)->pluck('id');
        $toInclude = (clone $published)->where('google_noindex', true)->whereIn('id', $keep)->pluck('id');

        if ($this->option('only-include')) {
            $toExclude = collect();
        }

        $this->info("Publicadas: {$total}. Se quedan en Google: ".count($keep).'.');
        $this->line('Salen de Google ahora: '.$toExclude->count().'. Vuelven a Google: '.$toInclude->count().'.');

        if (! $this->option('apply')) {
            $this->comment('Nada cambiado. Repite con --apply para guardarlo.');

            return self::SUCCESS;
        }

        // Sin tocar updated_at: no es un cambio de contenido y esa fecha sale
        // en la ficha y en el sitemap.
        foreach ($toExclude->chunk(500) as $ids) {
            DB::table('skills')->whereIn('id', $ids)->update(['google_noindex' => true]);
        }

        foreach ($toInclude->chunk(500) as $ids) {
            DB::table('skills')->whereIn('id', $ids)->update(['google_noindex' => false]);
        }

        $this->info('Guardado.');

        return self::SUCCESS;
    }

    /**
     * @return array<int, int>
     */
    public function keepIds(): array
    {
        // Agregado en SQL portable (las pruebas usan SQLite) y filtrado aquí.
        $views = DB::table('page_views')
            ->where('path', 'like', '/skills/%')
            ->groupBy('path')
            ->select('path')
            ->selectRaw("sum(case when lower(coalesce(referrer, '')) like '%google%' then 1 else 0 end) as google")
            ->selectRaw('count(distinct visitor) as visitors')
            ->get()
            ->filter(fn ($row) => (int) $row->google > 0 || (int) $row->visitors >= 2)
            ->map(fn ($row) => preg_match('#^/skills/([^/]+)$#', $row->path, $m) ? $m[1] : null)
            ->filter()
            ->values();

        $used = DB::table('skill_actions')->whereIn('action', self::USE_ACTIONS)->distinct()->pluck('skill_id');
        $saved = DB::table('saved_skills')->distinct()->pluck('skill_id');

        return Skill::query()
            ->where('status', 'published')
            ->where(function ($q) use ($views, $used, $saved) {
                $q->where('created_at', '>=', self::EDITORIAL_SINCE)
                    ->orWhereIn('slug', $views->merge($this->editorialSlugs())->unique()->values())
                    ->orWhereIn('id', $used->merge($saved)->unique()->values());
            })
            ->pluck('id')
            ->all();
    }

    /**
     * Fichas enlazadas a mano desde guías, datos editoriales, vistas o código,
     * y las que tienen contenido propio en skill-content.json.
     *
     * @return array<int, string>
     */
    public function editorialSlugs(): array
    {
        $slugs = [];
        $dirs = [resource_path('guides'), resource_path('data'), resource_path('views'), resource_path('js'), app_path('Support')];

        foreach ($dirs as $dir) {
            if (! File::isDirectory($dir)) {
                continue;
            }

            foreach (File::allFiles($dir) as $file) {
                preg_match_all('#/skills/([a-z0-9]+(?:-[a-z0-9]+)+)#', $file->getContents(), $m);
                array_push($slugs, ...$m[1]);
            }
        }

        $content = resource_path('data/skill-content.json');

        if (File::exists($content)) {
            array_push($slugs, ...array_keys(json_decode(File::get($content), true) ?: []));
        }

        return array_values(array_unique($slugs));
    }
}
