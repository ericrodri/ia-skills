<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Registro de guías editoriales.
 *
 * Las guías son páginas Blade renderizadas en el servidor (no Inertia): son
 * contenido puramente informativo, así que se sirven como HTML plano para que
 * cualquier crawler las lea sin ejecutar JavaScript y para no arrastrar el
 * bundle de Vue en páginas que no necesitan interactividad.
 *
 * Cada fichero de resources/guides/*.php devuelve un array con los metadatos
 * y el cuerpo en HTML.
 */
class Guides
{
    /** Orden de publicación: primero el contenido pilar. */
    private const ORDER = [
        'que-es-un-skill-de-ia',
        'que-son-los-skills-de-claude-code',
        'agent-skills-estandar-abierto',
        'empezar-con-claude-code',
        'como-crear-un-skill-para-claude-code',
        'skills-de-ia-mas-virales',
        'que-es-la-inteligencia-artificial',
        'aprender-ia-desde-cero-plan-de-30-dias',
        'cursos-de-inteligencia-artificial',
        'como-escribir-prompts-efectivos',
        'aprender-ingles-con-ia',
        'planificar-un-viaje-con-ia',
        'menu-semanal-con-ia',
        'felicitar-la-navidad-con-ia',
        'menu-de-navidad-con-ia',
        'fotos-de-navidad-con-ia',
        'loteria-de-navidad-con-ia',
        'carta-a-los-reyes-magos-con-ia',
        'propositos-de-ano-nuevo-con-ia',
        'hacer-un-calendario-con-ia',
        'san-valentin-con-ia',
        'carnaval-con-ia',
        'felicitar-un-cumpleanos-con-ia',
        'hacer-invitaciones-con-ia',
        'hacer-un-cartel-con-ia',
        'hacer-una-infografia-con-ia',
        'comprar-con-ia-black-friday',
        'ideas-de-regalo-y-amigo-invisible-con-ia',
        'hacer-un-arbol-genealogico-con-ia',
        'escribir-una-biografia-con-ia',
        'presupuesto-personal-y-ahorro-con-ia',
        'entender-tu-nomina-con-ia',
        'pedir-un-aumento-de-sueldo-con-ia',
        'plan-de-entrenamiento-con-ia',
        'contar-calorias-con-ia',
        'interpretar-una-analitica-con-ia',
        'mejorar-perfil-de-linkedin-con-ia',
        'como-usar-chatgpt',
        'como-usar-gemini',
        'como-usar-claude',
        'como-usar-perplexity',
        'como-usar-deepseek',
        'como-usar-grok',
        'como-usar-copilot',
        'quitar-la-ia-de-google',
        'dots-de-chatgpt',
        'limites-de-chatgpt-claude-y-gemini',
        'quitar-muse-de-whatsapp',
        'meta-ai-en-whatsapp',
        'quitar-copilot-de-windows-y-office',
        'cual-es-la-mejor-ia',
        'herramientas-de-ia-gratis',
        'vale-la-pena-pagar-chatgpt-plus',
        'claude-max-vs-chatgpt-pro',
        'ventana-de-contexto-conversaciones-largas',
        'prompts-de-ia-por-profesion',
        'prompts-para-diseno-grafico',
        'prompts-para-arquitectura',
        'crear-imagenes-con-ia',
        'crear-musica-con-ia',
        'editar-fotos-con-ia',
        'prompts-para-editar-fotos-con-ia',
        'quitar-el-fondo-de-una-foto-con-ia',
        'detectar-imagenes-hechas-con-ia',
        'crear-stickers-con-ia',
        'crear-fondos-de-pantalla-con-ia',
        'dibujos-para-colorear-con-ia',
        'crear-un-comic-con-ia',
        'convertir-una-foto-en-dibujo-con-ia',
        'disfraz-de-halloween-con-ia',
        'restaurar-fotos-antiguas-con-ia',
        'mejorar-calidad-de-una-foto-con-ia',
        'animar-una-foto-con-ia',
        'crear-un-logo-con-ia',
        'nombre-para-tu-negocio-con-ia',
        'nombre-para-un-bebe-con-ia',
        'disenar-un-tatuaje-con-ia',
        'decorar-tu-casa-con-ia',
        'identificar-plantas-con-ia',
        'crear-videos-con-ia',
        'convertir-texto-a-voz-con-ia',
        'crear-una-pagina-web-con-ia',
        'crear-un-videojuego-con-ia',
        'ia-para-redes-sociales',
        'gpts-proyectos-y-skills',
        'que-es-un-agente-de-ia',
        'que-tareas-de-tu-profesion-automatiza-la-ia',
        'va-la-ia-a-sustituir-mi-trabajo',
        'trabajar-en-inteligencia-artificial',
        'claude-vs-chatgpt-para-trabajar',
        'chatgpt-vs-gemini',
        'perplexity-vs-chatgpt',
        'copilot-vs-chatgpt',
        'chatgpt-siempre-te-da-la-razon',
        'que-la-ia-escriba-como-un-humano',
        'chatgpt-no-funciona',
        'gemini-no-genera-imagenes',
        'cuanta-agua-y-energia-gasta-la-ia',
        'chatgpt-claude-y-gemini-para-ordenador',
        'hablar-con-chatgpt-por-voz',
        'que-es-nano-banana',
        'memoria-e-historial-de-chatgpt',
        'pasar-de-chatgpt-a-claude-o-gemini',
        'desactivar-gemini-en-el-movil',
        'usar-chatgpt-como-psicologo',
        'como-usar-elevenlabs',
        'clonar-tu-voz-con-ia',
        'doblar-un-video-con-ia',
        'declaracion-de-la-renta-con-ia',
        'invertir-en-bolsa-con-ia',
        'contabilidad-con-ia',
        'borrar-personas-de-una-foto-con-ia',
        'pasar-una-foto-a-texto-con-ia',
        'convertir-una-imagen-a-vector',
        'agentes-de-escritorio-cowork-chatgpt-work',
        'microsoft-365-copilot-en-el-trabajo',
        'ia-para-programar',
        'claude-code-vs-cursor',
        'plugins-y-mcp-en-claude-code',
        'conectar-ia-skills-a-claude',
        'automatizar-tareas-con-ia-en-el-trabajo',
        'automatizar-sin-programar-n8n-make-zapier',
        'crear-tu-herramienta-con-ia-sin-programar',
        'conectar-claude-con-unity',
        'ia-para-autonomos-y-pymes',
        'plan-de-negocio-con-ia',
        'hacer-un-analisis-dafo-con-ia',
        'ganar-dinero-con-ia',
        'chatbot-de-atencion-al-cliente-con-ia',
        'ia-en-excel-y-google-sheets',
        'hacer-un-cuadrante-de-turnos-con-ia',
        'ia-para-reuniones-y-actas',
        'presentaciones-con-ia',
        'hacer-un-informe-con-ia',
        'video-y-audio-con-ia-en-el-trabajo',
        'synthesia-vs-heygen',
        'pasar-audio-a-texto-con-ia',
        'escribir-correos-con-ia',
        'escribir-una-reclamacion-con-ia',
        'carta-de-baja-voluntaria-con-ia',
        'revisar-un-contrato-con-ia',
        'prompts-para-abogados',
        'escribir-un-discurso-con-ia',
        'mensaje-de-pesame-con-ia',
        'mensaje-de-despedida-con-ia',
        'escribir-una-carta-de-agradecimiento-con-ia',
        'escribir-un-poema-con-ia',
        'escribir-una-carta-de-amor-con-ia',
        'escribir-un-libro-con-ia',
        'crear-un-cuento-infantil-con-ia',
        'crear-un-podcast-con-ia',
        'resumir-documentos-largos-con-ia',
        'resumir-un-libro-con-ia',
        'resumir-videos-de-youtube-con-ia',
        'traducir-con-ia',
        'corregir-ortografia-con-ia',
        'parafrasear-textos-con-ia',
        'organizar-tu-tiempo-con-ia',
        'gemini-notebook-antes-notebooklm',
        'prompts-para-notebooklm',
        'investigar-con-ia-deep-research',
        'errores-al-usar-ia-en-el-trabajo',
        'alucinaciones-de-la-ia',
        'se-nota-si-un-texto-lo-escribe-una-ia',
        'cv-y-carta-de-presentacion-con-ia',
        'carta-de-recomendacion-con-ia',
        'carta-de-motivacion-con-ia',
        'foto-de-perfil-profesional-con-ia',
        'crear-un-avatar-con-ia',
        'entrevista-de-trabajo-con-ia',
        'buscar-trabajo-con-ia',
        'ia-para-profesores',
        'hacer-un-examen-tipo-test-con-ia',
        'estudiar-con-ia',
        'ayudar-con-los-deberes-con-ia',
        'comentario-de-texto-con-ia',
        'hacer-una-redaccion-con-ia',
        'mapas-mentales-y-esquemas-con-ia',
        'resolver-problemas-de-matematicas-con-ia',
        'tfg-con-ia',
        'citar-en-apa-con-ia',
        'preparar-oposiciones-con-ia',
        'medir-si-la-ia-ahorra-tiempo',
        'politica-de-uso-de-ia-en-la-empresa',
        'ai-act-obligaciones-empresas',
        'usar-ia-sin-filtrar-datos-de-clientes',
        'estafas-con-ia-deepfakes-y-suplantacion',
        'ia-local-privada-en-tu-ordenador',
        'imagenes-con-ia-derechos-y-uso-comercial',
        'escribir-contenido-seo-con-ia',
        'aparecer-en-chatgpt-y-perplexity-geo',
        'ai-overviews-caida-de-clics',
        'keyword-research-con-ia',
        'medir-el-trafico-de-ia',
        'auditoria-seo-tecnica',
        'eeat-experiencia-contenido-con-ia',
        'datos-estructurados-para-ia',
        'seo-programatico-con-ia',
        'seo-local-con-ia',
        'llms-txt-sirve-para-algo',
        'enlazado-interno-y-arquitectura-web',
        'actualizar-contenido-antiguo-con-ia',
        'menciones-de-marca-y-enlaces',
        'autoridad-tematica-y-clusters-de-contenido',
        'canibalizacion-de-keywords',
        'diagnosticar-caida-de-trafico-seo',
        'intencion-de-busqueda-en-seo',
        'paginas-que-google-no-indexa',
        'migracion-web-sin-perder-seo',
        'google-search-console-guia',
        'modo-ia-de-google',
        'titulos-y-meta-descriptions-que-consiguen-clics',
        'google-discover-como-aparecer',
        'seo-para-tiendas-online',
        'posicionar-una-web-nueva-en-google',
        'robots-txt-y-bots-de-ia',
        'herramientas-seo-gratis',
        'analisis-de-competencia-seo',
        'que-es-jev-modelo-system-one',
    ];

    /** @var array<string, array<string, mixed>>|null */
    private static ?array $cache = null;

    /**
     * @return array<int, array<string, mixed>>
     */
    public static function all(): array
    {
        return array_values(self::load());
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        return self::load()[$slug] ?? null;
    }

    /**
     * Guías relacionadas, con relleno automático si la guía no declara ninguna.
     *
     * @param  array<string, mixed>  $guide
     * @return array<int, array<string, mixed>>
     */
    public static function related(array $guide, int $limit = 3): array
    {
        $all = self::load();

        $related = collect($guide['related'] ?? [])
            ->map(fn (string $slug) => $all[$slug] ?? null)
            ->filter()
            ->values();

        if ($related->count() < $limit) {
            $related = $related->concat(
                collect($all)
                    ->reject(fn (array $other) => $other['slug'] === $guide['slug']
                        || $related->contains(fn (array $r) => $r['slug'] === $other['slug']))
                    ->values()
            );
        }

        return $related->take($limit)->all();
    }

    public static function lastModified(): string
    {
        $dates = array_column(self::all(), 'updated');

        return $dates ? Carbon::parse(max($dates))->toAtomString() : now()->toAtomString();
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private static function load(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $guides = [];

        foreach (self::ORDER as $slug) {
            $path = resource_path("guides/{$slug}.php");

            if (! is_file($path)) {
                continue;
            }

            $guide = require $path;
            $guide['slug'] = $slug;
            $guides[$slug] = $guide;
        }

        return self::$cache = $guides;
    }
}
