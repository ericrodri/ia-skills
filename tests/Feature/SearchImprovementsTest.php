<?php

namespace Tests\Feature;

use App\Http\Middleware\HandleInertiaRequests;
use App\Models\Skill;
use App\Models\User;
use App\Support\SearchMisses;
use App\Support\Seo;
use App\Support\SkillSearch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Búsqueda del catálogo: sinónimos, sugerencias cuando no hay resultados y
 * registro de lo que no se encuentra (App\Support\SkillSearch y SearchMisses).
 * Los tests corren en SQLite, así que cubren el camino de respaldo con LIKE.
 */
class SearchImprovementsTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0 Safari/537.36';

    /** Una búsqueda como la que hace la página mientras se escribe. */
    private function searchFromPage(string $q, string $agent = self::BROWSER, string $extra = '')
    {
        $version = app(HandleInertiaRequests::class)->version(Request::create('/'));

        return $this->withHeaders(array_filter([
            'User-Agent' => $agent,
            'X-Inertia' => 'true',
            'X-Inertia-Version' => $version,
        ]))->get('/skills?q='.urlencode($q).$extra);
    }

    public function test_los_sinonimos_encuentran_lo_que_el_catalogo_dice_de_otra_forma(): void
    {
        Skill::factory()->create(['title' => 'Resumen de historia clínica para salud', 'description' => 'Para consultas']);
        Skill::factory()->create(['title' => 'Plan de marketing', 'description' => 'Campañas']);

        $this->get('/skills?q=medicina')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('skills.total', 1)
                ->where('skills.data.0.title', 'Resumen de historia clínica para salud')
                ->where('suggestions', []));
    }

    public function test_creacion_encuentra_las_fichas_que_dicen_crear(): void
    {
        Skill::factory()->create(['title' => 'Prompt para crear el personaje de tus anuncios', 'description' => 'Mismo protagonista']);

        $this->get('/skills?q='.urlencode('creación de personaje'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('skills.total', 1));
    }

    public function test_lector_pdf_encuentra_las_fichas_de_resumir_pdfs(): void
    {
        Skill::factory()->create(['title' => 'Prompt para resumir un PDF largo con IA', 'description' => 'Sin perder lo importante']);
        Skill::factory()->create(['title' => 'Plan de marketing', 'description' => 'Campañas']);

        $this->get('/skills?q='.urlencode('lector pdf'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('skills.total', 1)
                ->where('skills.data.0.title', 'Prompt para resumir un PDF largo con IA'));
    }

    public function test_eccomerce_mal_escrito_encuentra_las_fichas_de_ecommerce(): void
    {
        Skill::factory()->create(['title' => 'Email marketing para ecommerce', 'description' => 'Carrito abandonado']);
        Skill::factory()->create(['title' => 'Fotos de producto para tu tienda online', 'description' => 'Con IA']);
        Skill::factory()->create(['title' => 'Plan de marketing', 'description' => 'Campañas']);

        $this->get('/skills?q=eccomerce')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('skills.total', 2));
    }

    public function test_los_guiones_separan_palabras_y_las_erratas_de_design_encuentran_la_ficha(): void
    {
        Skill::factory()->create(['title' => 'Grill Me — Claude te interroga sobre tu plan', 'description' => 'Skill de Matt Pocock']);
        Skill::factory()->create(['title' => 'Frontend Design — La skill oficial de Anthropic', 'description' => 'Interfaces con criterio visual']);
        Skill::factory()->create(['title' => 'Plan de marketing', 'description' => 'Campañas']);

        // «grill-me» se buscaba como una sola palabra y la ficha dice «Grill Me».
        $this->get('/skills?q=grill-me')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('skills.total', 1)
                ->where('skills.data.0.title', 'Grill Me — Claude te interroga sobre tu plan'));

        foreach (['frontend desing', 'fronted design', 'frontend-desgin'] as $q) {
            $this->get('/skills?q='.urlencode($q))
                ->assertOk()
                ->assertInertia(fn ($page) => $page->where('skills.total', 1));
        }
    }

    public function test_sfx_y_casacion_encuentran_sus_fichas(): void
    {
        Skill::factory()->create(['title' => 'Prompt para crear efectos de sonido con IA para tu vídeo', 'description' => 'Para ElevenLabs']);
        Skill::factory()->create(['title' => 'Investigar jurisprudencia del sector con IA', 'description' => 'Tendencias legales']);
        Skill::factory()->create(['title' => 'Plan de marketing', 'description' => 'Campañas']);

        foreach (['sfx' => 'Prompt para crear efectos de sonido con IA para tu vídeo', 'casación' => 'Investigar jurisprudencia del sector con IA', 'sentencias' => 'Investigar jurisprudencia del sector con IA'] as $q => $title) {
            $this->get('/skills?q='.urlencode($q))
                ->assertOk()
                ->assertInertia(fn ($page) => $page->where('skills.total', 1)
                    ->where('skills.data.0.title', $title));
        }
    }

    public function test_fondo_difuminado_encuentra_las_fichas_de_fondo_desenfocado(): void
    {
        Skill::factory()->create(['title' => 'Prompt para una foto de móvil', 'description' => 'Con el fondo desenfocado natural']);
        Skill::factory()->create(['title' => 'Prompt para cambiar el fondo de una foto', 'description' => 'Otro lugar']);

        $this->get('/skills?q='.urlencode('fondo difuminado'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('skills.total', 1)
                ->where('skills.data.0.title', 'Prompt para una foto de móvil'));
    }

    public function test_navidena_y_cicd_encuentran_sus_fichas(): void
    {
        Skill::factory()->create(['title' => 'Prompt para escribir una felicitación de Navidad', 'description' => 'Para una tarjeta']);
        Skill::factory()->create(['title' => 'CI/CD con GitHub Actions', 'description' => 'Pipeline completo']);

        foreach (['tarjeta navideña' => 'Prompt para escribir una felicitación de Navidad', 'pipeline-cicd' => 'CI/CD con GitHub Actions', 'pipeline ci cd' => 'CI/CD con GitHub Actions'] as $q => $title) {
            $this->get('/skills?q='.urlencode($q))
                ->assertOk()
                ->assertInertia(fn ($page) => $page->where('skills.total', 1)->where('skills.data.0.title', $title));
        }
    }

    /** El índice de PostgreSQL guarda «CI/CD» con la barra: hay que buscarla. */
    public function test_la_ultima_palabra_con_signos_se_busca_tambien_como_se_ha_escrito(): void
    {
        $wordQuery = new \ReflectionMethod(SkillSearch::class, 'wordQuery');

        $this->assertSame(['CICD', 'CI/CD'], $wordQuery->invoke(null, 'CI/CD', true)[1]);
        $this->assertSame(['excel'], $wordQuery->invoke(null, 'excel', true)[1]);
        $this->assertSame(['a/b'], $wordQuery->invoke(null, 'a/b', true)[1]);
    }

    public function test_el_title_lleva_la_marca_solo_si_cabe(): void
    {
        $this->assertSame('Prompt para un logo | ia-skills', Seo::normalize(['title' => 'Prompt para un logo'])['title']);

        $largo = 'Prompt para hacer una foto con tu yo de niño con ChatGPT o Gemini';
        $this->assertSame($largo, Seo::normalize(['title' => $largo])['title']);
    }

    public function test_hoja_de_vida_encuentra_las_fichas_de_curriculum(): void
    {
        Skill::factory()->create(['title' => 'Prompt para adaptar tu currículum a una oferta', 'description' => 'Ajusta tu CV']);
        Skill::factory()->create(['title' => 'Plan de marketing', 'description' => 'Campañas']);

        $this->get('/skills?q='.urlencode('Hoja de vida'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('skills.total', 1)
                ->where('skills.data.0.title', 'Prompt para adaptar tu currículum a una oferta'));
    }

    public function test_las_palabras_vacias_no_bloquean_la_busqueda(): void
    {
        Skill::factory()->create(['title' => 'Prompt para retocar un selfie con Gemini', 'description' => 'Luz y piel']);
        Skill::factory()->create(['title' => 'Plan de marketing', 'description' => 'Campañas']);

        $this->get('/skills?q='.urlencode('retocar una selfie'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('skills.total', 1)
                ->where('skills.data.0.title', 'Prompt para retocar un selfie con Gemini'));
    }

    public function test_las_palabras_genericas_del_catalogo_no_bloquean_la_busqueda(): void
    {
        Skill::factory()->create(['title' => 'Crear videos de producto con Runway', 'description' => 'Anuncios cortos']);
        Skill::factory()->create(['title' => 'Plan de marketing', 'description' => 'Campañas']);

        $this->get('/skills?q='.urlencode('skill para generación de videos'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('skills.total', 1)
                ->where('skills.data.0.title', 'Crear videos de producto con Runway'));
    }

    public function test_los_sinonimos_ignoran_tildes_y_mayusculas(): void
    {
        $this->assertSame(['enfermera', 'enfermero', 'salud', 'paciente'], SkillSearch::synonyms('Enfermería'));
        $this->assertSame([], SkillSearch::synonyms('flutter'));
    }

    public function test_el_singular_de_los_plurales(): void
    {
        $this->assertSame('archivo', SkillSearch::singular('archivos'));
        $this->assertSame('propiedad', SkillSearch::singular('Propiedades'));
        $this->assertSame('imagen', SkillSearch::singular('imágenes'));
        $this->assertSame('token', SkillSearch::singular('tokens'));
        // Muy corto como prefijo, no es plural o acaba en doble s.
        $this->assertNull(SkillSearch::singular('redes'));
        $this->assertNull(SkillSearch::singular('logo'));
        $this->assertNull(SkillSearch::singular('express'));
    }

    public function test_los_plurales_encuentran_las_fichas_en_singular(): void
    {
        Skill::factory()->create(['title' => 'Extraer datos de un archivo PDF a una tabla', 'description' => 'Facturas y contratos']);

        $this->get('/skills?q='.urlencode('extraer información de archivos'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('skills.total', 1));
    }

    public function test_las_busquedas_en_forma_de_pregunta_encuentran_la_ficha(): void
    {
        Skill::factory()->create([
            'title' => 'Prompt para mejorar o modernizar un logo con IA sin perder su esencia',
            'description' => 'Tres propuestas que mantienen lo que la gente ya reconoce.',
        ]);

        // Búsqueda real del 10-12-2026.
        $this->get('/skills?q='.urlencode('cómo modernizar un logotipo manteniendo la esencia'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('skills.total', 1));
    }

    public function test_alquiler_encuentra_los_contratos_de_arrendamiento(): void
    {
        Skill::factory()->create(['title' => 'Redactar y revisar contratos de arrendamiento comercial', 'description' => 'Locales y oficinas']);

        $this->get('/skills?q='.urlencode('contratos alquiler'))
            ->assertOk()
            ->assertInertia(fn ($page) => $page->where('skills.total', 1));
    }

    public function test_sin_resultados_sugiere_fichas_que_coinciden_con_alguna_palabra(): void
    {
        $match = Skill::factory()->create(['title' => 'Quitar el fondo de una foto', 'description' => 'Recorte limpio']);
        Skill::factory()->create(['title' => 'Plan de marketing', 'description' => 'Campañas']);

        $this->get('/skills?q='.urlencode('fondo xyzzy'))
            ->assertInertia(fn ($page) => $page
                ->where('skills.total', 0)
                ->has('suggestions', 1)
                ->where('suggestions.0.slug', $match->slug));
    }

    /**
     * Búsqueda real del 30-12-2026. Lo que decide es la palabra poco común, no
     * la que sale en muchas fichas.
     */
    public function test_una_frase_larga_sugiere_por_la_palabra_menos_comun(): void
    {
        // Sin tildes ni eñes: SQLite no tiene unaccent.
        $fiesta = Skill::factory()->create(['title' => 'Organizar una fiesta de cumpleanos', 'description' => 'Juegos para todas las edades']);
        foreach (range(1, 6) as $i) {
            Skill::factory()->create(['title' => "Plataforma infantil $i", 'description' => 'Diseño infantil', 'popularity' => 900]);
        }
        Skill::factory()->create(['title' => 'Hola a todos', 'description' => 'Saludo de cada mañana']);

        $this->get('/skills?q='.urlencode('hola. mañana es el cumple de mi niño 9 años qnpuedobahcer'))
            ->assertInertia(fn ($page) => $page
                ->where('skills.total', 0)
                ->where('related', true)
                ->where('suggestions.0.slug', $fiesta->slug)
                ->where('suggestions', fn ($s) => collect($s)->doesntContain('title', 'Hola a todos')));
    }

    public function test_las_sugerencias_poco_parecidas_se_quedan_fuera(): void
    {
        $lapida = Skill::factory()->create(['title' => 'Frases para una lapida', 'description' => 'Para un familiar']);
        foreach (range(1, 8) as $i) {
            Skill::factory()->create(['title' => "Marketing $i", 'description' => 'El mensaje de tu marca']);
        }

        $this->get('/skills?q='.urlencode('mensaje para lapida de mi tio'))
            ->assertInertia(fn ($page) => $page->has('suggestions', 1)->where('suggestions.0.slug', $lapida->slug));
    }

    public function test_solo_corrige_en_las_sugerencias_lo_que_no_esta_en_ninguna_ficha(): void
    {
        $spring = Skill::factory()->create(['title' => 'API con Spring Boot', 'description' => 'Validación y errores']);
        Skill::factory()->count(3)->create(['title' => 'Sprint planning', 'description' => 'Del backlog al sprint']);
        $propiedades = Skill::factory()->create(['title' => 'Valoración de propiedades', 'description' => 'Vender propiedades']);
        Skill::factory()->create(['title' => 'Fotos de propiedades', 'description' => 'Para el anuncio']);

        $this->get('/skills?q='.urlencode('spring bootjava'))
            ->assertInertia(fn ($page) => $page->has('suggestions', 1)->where('suggestions.0.slug', $spring->slug));

        $this->get('/skills?q='.urlencode('valoracion prpiedades keycloak'))
            ->assertInertia(fn ($page) => $page->where('related', true)
                ->where('suggestions', fn ($s) => collect($s)->contains('slug', $propiedades->slug)));
    }

    public function test_aprender_a_invertir_no_exige_la_preposicion(): void
    {
        Skill::factory()->create(['title' => 'Aprende finanzas personales', 'description' => 'Antes de invertir, un colchón']);

        foreach (['aprender a invertir', 'aprender a inverto'] as $q) {
            $this->get('/skills?q='.urlencode($q))
                ->assertInertia(fn ($page) => $page->where('skills.total', 1));
        }
    }

    /** Cien palabras tenían a la base de datos diez segundos trabajando. */
    public function test_solo_cuentan_las_primeras_palabras_distintas(): void
    {
        $query = Skill::published();
        SkillSearch::apply($query, str_repeat('contrato alquiler ', 50));
        $this->assertLessThan(20, count($query->getBindings()));

        $query = Skill::published();
        SkillSearch::apply($query, implode(' ', array_map(fn ($i) => "contrato$i", range(1, 80))));
        $this->assertCount(1 + 12 * 2, $query->getBindings());

        $this->get('/skills?q='.urlencode(str_repeat('zzqqxx ', 90)))->assertOk();
    }

    public function test_los_signos_pegados_no_bloquean_la_busqueda(): void
    {
        Skill::factory()->create(['title' => 'Prompt para modernizar un logo', 'description' => 'Sin perder su esencia']);

        $this->get('/skills?q='.urlencode('hola. ¿como modernizar un logo'))
            ->assertInertia(fn ($page) => $page->where('skills.total', 1));
    }

    public function test_el_plural_de_una_palabra(): void
    {
        $this->assertSame('efectos', SkillSearch::plural('efecto'));
        $this->assertSame('imagenes', SkillSearch::plural('Imagen'));
        $this->assertSame('aprendices', SkillSearch::plural('aprendiz'));
        $this->assertNull(SkillSearch::plural('luz'));
        $this->assertNull(SkillSearch::plural('efectos'));
        $this->assertNull(SkillSearch::plural('ci/cd'));
    }

    public function test_si_ninguna_palabra_coincide_sugiere_las_mas_vistas(): void
    {
        Skill::factory()->create(['title' => 'Poco vista', 'popularity' => 1]);
        $top = Skill::factory()->create(['title' => 'Muy vista', 'popularity' => 500]);

        $this->get('/skills?q=zzzqqq')
            ->assertInertia(fn ($page) => $page
                ->where('skills.total', 0)
                ->where('related', false)
                ->has('suggestions', 2)
                ->where('suggestions.0.slug', $top->slug));
    }

    public function test_apunta_las_busquedas_sin_resultados_hechas_desde_la_pagina(): void
    {
        Skill::factory()->create(['title' => 'Plan de marketing']);

        $this->searchFromPage('MiniPlayTech  Suites')->assertOk();
        $this->searchFromPage('miniplaytech suites')->assertOk();
        // Con resultados no se apunta.
        $this->searchFromPage('marketing')->assertOk();

        $rows = DB::table('search_misses')->get();
        $this->assertCount(1, $rows);
        $this->assertSame('miniplaytech suites', $rows[0]->term);
        $this->assertSame(2, (int) $rows[0]->hits);
    }

    public function test_no_apunta_bots_admins_textos_cortos_ni_peticiones_sin_la_pagina(): void
    {
        // Sin la cabecera de Inertia (un enlace o un rastreador que ignora robots.txt).
        $this->withHeaders(['User-Agent' => self::BROWSER])->get('/skills?q=nadaqueencontrar')->assertOk();
        // Un bot que se declara.
        $this->searchFromPage('nadaqueencontrar', 'Mozilla/5.0 (compatible; bingbot/2.0)');
        // Muy corto: es alguien empezando a escribir.
        $this->searchFromPage('zq');
        // Con otro filtro, el vacío puede deberse al filtro.
        $this->searchFromPage('nadaqueencontrar', self::BROWSER, '&tool=Gemini')->assertOk();
        // El admin probando la búsqueda.
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->searchFromPage('nadaqueencontrar');

        $this->assertSame(0, DB::table('search_misses')->count());
    }

    public function test_el_informe_se_queda_con_el_texto_completo_y_no_con_lo_tecleado_a_medias(): void
    {
        $day = now()->toDateString();
        DB::table('search_misses')->insert([
            ['day' => $day, 'term' => 'miniplay', 'hits' => 1],
            ['day' => $day, 'term' => 'miniplaytech', 'hits' => 1],
            ['day' => $day, 'term' => 'miniplaytech suites', 'hits' => 3],
            ['day' => $day, 'term' => 'medicina', 'hits' => 2],
        ]);

        $this->assertSame(
            [['label' => 'miniplaytech suites', 'hits' => 3], ['label' => 'medicina', 'hits' => 2]],
            SearchMisses::report($day, $day),
        );
    }

    public function test_el_panel_muestra_las_busquedas_sin_resultados(): void
    {
        DB::table('search_misses')->insert(['day' => now()->toDateString(), 'term' => 'medicina', 'hits' => 4]);

        $this->actingAs(User::factory()->create(['is_admin' => true]))
            ->get(route('admin.analytics', ['dias' => 7]))
            ->assertInertia(fn ($page) => $page->where('report.searchMisses.0', ['label' => 'medicina', 'hits' => 4]));
    }

    public function test_feed_con_barra_redirige_al_feed_xml(): void
    {
        $this->get('/feed/')->assertStatus(301)->assertRedirect('/feed.xml');
        $this->get('/feed')->assertStatus(301)->assertRedirect('/feed.xml');
    }

    public function test_cuenta_los_clics_en_siguiente_paso(): void
    {
        $skill = Skill::factory()->create();

        $this->withHeaders(['User-Agent' => self::BROWSER])
            ->post(route('analytics.action'), ['s' => $skill->slug, 'a' => 'siguiente'])
            ->assertNoContent();

        $this->assertSame(1, (int) DB::table('skill_actions')->where('action', 'siguiente')->value('hits'));
    }

    public function test_cuenta_el_sigue_con_al_volver_de_la_ia(): void
    {
        $skill = Skill::factory()->create();

        foreach (['vuelta_visto', 'vuelta_clic', 'vuelta_cerrar'] as $action) {
            $this->withHeaders(['User-Agent' => self::BROWSER])
                ->post(route('analytics.action'), ['s' => $skill->slug, 'a' => $action])
                ->assertNoContent();
        }

        $this->assertSame(3, (int) DB::table('skill_actions')->where('skill_id', $skill->id)->whereIn('action', ['vuelta_visto', 'vuelta_clic', 'vuelta_cerrar'])->sum('hits'));
    }

    public function test_una_errata_ensena_lo_que_sale_con_la_palabra_corregida(): void
    {
        Skill::factory()->create(['title' => 'Prompt para tu curriculum', 'description' => 'Adaptarlo a la oferta']);
        // Sin tilde: SQLite no tiene unaccent.
        Skill::factory()->create(['title' => 'Revisar un curriculum', 'description' => 'Opinión sincera']);

        $this->searchFromPage('curriculun')
            ->assertOk()
            ->assertJsonPath('props.corrected', 'curriculum')
            ->assertJsonPath('props.skills.total', 2)
            ->assertJsonPath('props.suggestions', [])
            // La caja de búsqueda conserva lo que se escribió.
            ->assertJsonPath('props.filters.q', 'curriculun');

        // Sigue contando como búsqueda sin resultado: la corrección puede fallar.
        $this->assertSame(1, DB::table('search_misses')->where('term', 'curriculun')->count());
    }

    public function test_embarazada_encuentra_las_fichas_de_embarazo(): void
    {
        Skill::factory()->create(['title' => 'Prompt para hacer fotos de embarazo con IA', 'description' => 'Con tu foto del móvil']);

        foreach (['foto embarazada', 'fotos embarazadas'] as $term) {
            $this->searchFromPage($term)->assertOk()->assertJsonPath('props.skills.total', 1);
        }
    }

    public function test_no_corrige_lo_que_no_es_una_errata(): void
    {
        Skill::factory()->count(2)->create(['title' => 'Las razones de un regulador', 'description' => 'Razón y currículum']);

        // Corta, con otra inicial o demasiado distinta: se deja como está.
        foreach (['raton', 'zurriculum', 'angular', 'keycloak', ''] as $term) {
            $this->assertNull(SkillSearch::correct($term), $term);
        }

        $this->assertSame('curriculum', SkillSearch::correct('curriuclum'));
        $this->assertSame('prompt curriculum', SkillSearch::correct('promnt curriculum'));

        $this->searchFromPage('keycloak')->assertJsonPath('props.corrected', null)->assertJsonPath('props.skills.total', 0);
    }
}
