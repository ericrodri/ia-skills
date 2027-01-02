<?php

namespace Tests\Feature;

use App\Support\Guides;
use App\Support\Seo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewGuidesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_guide_renders_with_seo_and_valid_internal_links(): void
    {
        $slugs = array_column(Guides::all(), 'slug');

        $this->assertContains('agent-skills-estandar-abierto', $slugs);
        $this->assertContains('que-es-un-skill-de-ia', $slugs);
        $this->assertContains('usar-ia-sin-filtrar-datos-de-clientes', $slugs);
        $this->assertContains('medir-si-la-ia-ahorra-tiempo', $slugs);
        $this->assertContains('ai-act-obligaciones-empresas', $slugs);
        $this->assertContains('ia-en-excel-y-google-sheets', $slugs);
        $this->assertContains('ia-para-reuniones-y-actas', $slugs);
        $this->assertContains('presentaciones-con-ia', $slugs);
        $this->assertContains('resumir-documentos-largos-con-ia', $slugs);
        $this->assertContains('errores-al-usar-ia-en-el-trabajo', $slugs);
        $this->assertContains('alucinaciones-de-la-ia', $slugs);
        $this->assertContains('se-nota-si-un-texto-lo-escribe-una-ia', $slugs);
        $this->assertContains('cv-y-carta-de-presentacion-con-ia', $slugs);
        $this->assertContains('agentes-de-escritorio-cowork-chatgpt-work', $slugs);
        $this->assertContains('que-tareas-de-tu-profesion-automatiza-la-ia', $slugs);
        $this->assertContains('gemini-notebook-antes-notebooklm', $slugs);
        $this->assertContains('ia-local-privada-en-tu-ordenador', $slugs);
        $this->assertContains('imagenes-con-ia-derechos-y-uso-comercial', $slugs);
        $this->assertContains('automatizar-sin-programar-n8n-make-zapier', $slugs);
        $this->assertContains('va-la-ia-a-sustituir-mi-trabajo', $slugs);
        $this->assertContains('microsoft-365-copilot-en-el-trabajo', $slugs);
        $this->assertContains('escribir-contenido-seo-con-ia', $slugs);
        $this->assertContains('entrevista-de-trabajo-con-ia', $slugs);
        $this->assertContains('ia-para-autonomos-y-pymes', $slugs);
        $this->assertContains('crear-tu-herramienta-con-ia-sin-programar', $slugs);
        $this->assertContains('estafas-con-ia-deepfakes-y-suplantacion', $slugs);
        $this->assertContains('ventana-de-contexto-conversaciones-largas', $slugs);
        $this->assertContains('aprender-ia-desde-cero-plan-de-30-dias', $slugs);
        $this->assertContains('video-y-audio-con-ia-en-el-trabajo', $slugs);
        $this->assertContains('ai-overviews-caida-de-clics', $slugs);
        $this->assertContains('keyword-research-con-ia', $slugs);
        $this->assertContains('medir-el-trafico-de-ia', $slugs);
        $this->assertContains('auditoria-seo-tecnica', $slugs);
        $this->assertContains('chatbot-de-atencion-al-cliente-con-ia', $slugs);
        $this->assertContains('eeat-experiencia-contenido-con-ia', $slugs);
        $this->assertContains('datos-estructurados-para-ia', $slugs);
        $this->assertContains('seo-programatico-con-ia', $slugs);
        $this->assertContains('seo-local-con-ia', $slugs);
        $this->assertContains('llms-txt-sirve-para-algo', $slugs);
        $this->assertContains('conectar-ia-skills-a-claude', $slugs);
        $this->assertContains('enlazado-interno-y-arquitectura-web', $slugs);
        $this->assertContains('actualizar-contenido-antiguo-con-ia', $slugs);
        $this->assertContains('menciones-de-marca-y-enlaces', $slugs);
        $this->assertContains('que-es-jev-modelo-system-one', $slugs);
        $this->assertContains('autoridad-tematica-y-clusters-de-contenido', $slugs);
        $this->assertContains('canibalizacion-de-keywords', $slugs);
        $this->assertContains('diagnosticar-caida-de-trafico-seo', $slugs);
        $this->assertContains('intencion-de-busqueda-en-seo', $slugs);
        $this->assertContains('paginas-que-google-no-indexa', $slugs);
        $this->assertContains('google-search-console-guia', $slugs);
        $this->assertContains('modo-ia-de-google', $slugs);
        $this->assertContains('titulos-y-meta-descriptions-que-consiguen-clics', $slugs);
        $this->assertContains('google-discover-como-aparecer', $slugs);
        $this->assertContains('seo-para-tiendas-online', $slugs);
        $this->assertContains('posicionar-una-web-nueva-en-google', $slugs);
        $this->assertContains('robots-txt-y-bots-de-ia', $slugs);
        $this->assertContains('herramientas-seo-gratis', $slugs);
        $this->assertContains('analisis-de-competencia-seo', $slugs);
        $this->assertContains('ia-para-profesores', $slugs);
        $this->assertContains('estudiar-con-ia', $slugs);
        $this->assertContains('tfg-con-ia', $slugs);
        $this->assertContains('crear-imagenes-con-ia', $slugs);
        $this->assertContains('herramientas-de-ia-gratis', $slugs);
        $this->assertContains('como-usar-chatgpt', $slugs);
        $this->assertContains('como-usar-gemini', $slugs);
        $this->assertContains('como-usar-claude', $slugs);
        $this->assertContains('como-usar-perplexity', $slugs);
        $this->assertContains('que-es-la-inteligencia-artificial', $slugs);
        $this->assertContains('como-usar-deepseek', $slugs);
        $this->assertContains('ia-para-programar', $slugs);
        $this->assertContains('cursos-de-inteligencia-artificial', $slugs);
        $this->assertContains('como-usar-grok', $slugs);
        $this->assertContains('crear-musica-con-ia', $slugs);
        $this->assertContains('chatgpt-vs-gemini', $slugs);
        $this->assertContains('meta-ai-en-whatsapp', $slugs);
        $this->assertContains('aprender-ingles-con-ia', $slugs);
        $this->assertContains('editar-fotos-con-ia', $slugs);
        $this->assertContains('cual-es-la-mejor-ia', $slugs);
        $this->assertContains('vale-la-pena-pagar-chatgpt-plus', $slugs);
        $this->assertContains('claude-max-vs-chatgpt-pro', $slugs);
        $this->assertContains('crear-una-pagina-web-con-ia', $slugs);
        $this->assertContains('crear-videos-con-ia', $slugs);
        $this->assertContains('pasar-audio-a-texto-con-ia', $slugs);
        $this->assertContains('crear-un-logo-con-ia', $slugs);
        $this->assertContains('como-usar-copilot', $slugs);
        $this->assertContains('plan-de-negocio-con-ia', $slugs);
        $this->assertContains('foto-de-perfil-profesional-con-ia', $slugs);
        $this->assertContains('planificar-un-viaje-con-ia', $slugs);
        $this->assertContains('resumir-videos-de-youtube-con-ia', $slugs);
        $this->assertContains('decorar-tu-casa-con-ia', $slugs);
        $this->assertContains('convertir-texto-a-voz-con-ia', $slugs);
        $this->assertContains('resolver-problemas-de-matematicas-con-ia', $slugs);
        $this->assertContains('menu-semanal-con-ia', $slugs);
        $this->assertContains('plan-de-entrenamiento-con-ia', $slugs);
        $this->assertContains('escribir-un-libro-con-ia', $slugs);
        $this->assertContains('escribir-un-discurso-con-ia', $slugs);
        $this->assertContains('mejorar-perfil-de-linkedin-con-ia', $slugs);
        $this->assertContains('crear-un-cuento-infantil-con-ia', $slugs);
        $this->assertContains('crear-un-podcast-con-ia', $slugs);
        $this->assertContains('ganar-dinero-con-ia', $slugs);
        $this->assertContains('mapas-mentales-y-esquemas-con-ia', $slugs);
        $this->assertContains('crear-un-avatar-con-ia', $slugs);
        $this->assertContains('restaurar-fotos-antiguas-con-ia', $slugs);
        $this->assertContains('trabajar-en-inteligencia-artificial', $slugs);
        $this->assertContains('disenar-un-tatuaje-con-ia', $slugs);
        $this->assertContains('preparar-oposiciones-con-ia', $slugs);
        $this->assertContains('felicitar-la-navidad-con-ia', $slugs);
        $this->assertContains('comprar-con-ia-black-friday', $slugs);
        $this->assertContains('detectar-imagenes-hechas-con-ia', $slugs);
        $this->assertContains('ideas-de-regalo-y-amigo-invisible-con-ia', $slugs);
        $this->assertContains('escribir-una-reclamacion-con-ia', $slugs);
        $this->assertContains('crear-stickers-con-ia', $slugs);
        $this->assertContains('presupuesto-personal-y-ahorro-con-ia', $slugs);
        $this->assertContains('buscar-trabajo-con-ia', $slugs);
        $this->assertContains('disfraz-de-halloween-con-ia', $slugs);
        $this->assertContains('corregir-ortografia-con-ia', $slugs);
        $this->assertContains('parafrasear-textos-con-ia', $slugs);
        $this->assertContains('revisar-un-contrato-con-ia', $slugs);
        $this->assertContains('escribir-un-poema-con-ia', $slugs);
        $this->assertContains('organizar-tu-tiempo-con-ia', $slugs);
        $this->assertContains('dibujos-para-colorear-con-ia', $slugs);
        $this->assertContains('felicitar-un-cumpleanos-con-ia', $slugs);
        $this->assertContains('nombre-para-tu-negocio-con-ia', $slugs);
        $this->assertContains('hacer-invitaciones-con-ia', $slugs);
        $this->assertContains('contar-calorias-con-ia', $slugs);
        $this->assertContains('mejorar-calidad-de-una-foto-con-ia', $slugs);
        $this->assertContains('crear-un-comic-con-ia', $slugs);
        $this->assertContains('carta-a-los-reyes-magos-con-ia', $slugs);
        $this->assertContains('crear-un-videojuego-con-ia', $slugs);
        $this->assertContains('convertir-una-foto-en-dibujo-con-ia', $slugs);
        $this->assertContains('interpretar-una-analitica-con-ia', $slugs);
        $this->assertContains('escribir-una-carta-de-amor-con-ia', $slugs);
        $this->assertContains('san-valentin-con-ia', $slugs);
        $this->assertContains('prompts-para-arquitectura', $slugs);
        $this->assertContains('prompts-para-abogados', $slugs);
        $this->assertContains('prompts-para-notebooklm', $slugs);
        $this->assertContains('quitar-muse-de-whatsapp', $slugs);
        $this->assertContains('quitar-la-ia-de-google', $slugs);
        $this->assertContains('dots-de-chatgpt', $slugs);
        $this->assertContains('limites-de-chatgpt-claude-y-gemini', $slugs);
        $this->assertContains('quitar-copilot-de-windows-y-office', $slugs);
        $this->assertContains('pasar-de-chatgpt-a-claude-o-gemini', $slugs);
        $this->assertContains('carnaval-con-ia', $slugs);
        $this->assertContains('carta-de-baja-voluntaria-con-ia', $slugs);
        $this->assertContains('identificar-plantas-con-ia', $slugs);
        $this->assertContains('resumir-un-libro-con-ia', $slugs);
        $this->assertContains('entender-tu-nomina-con-ia', $slugs);
        $this->assertContains('mensaje-de-pesame-con-ia', $slugs);
        $this->assertContains('carta-de-recomendacion-con-ia', $slugs);
        $this->assertContains('quitar-el-fondo-de-una-foto-con-ia', $slugs);
        $this->assertContains('nombre-para-un-bebe-con-ia', $slugs);
        $this->assertContains('pedir-un-aumento-de-sueldo-con-ia', $slugs);
        $this->assertContains('animar-una-foto-con-ia', $slugs);
        $this->assertContains('propositos-de-ano-nuevo-con-ia', $slugs);
        $this->assertContains('carta-de-motivacion-con-ia', $slugs);
        $this->assertContains('fotos-de-navidad-con-ia', $slugs);
        $this->assertContains('menu-de-navidad-con-ia', $slugs);
        $this->assertContains('comentario-de-texto-con-ia', $slugs);
        $this->assertContains('citar-en-apa-con-ia', $slugs);
        $this->assertContains('mensaje-de-despedida-con-ia', $slugs);
        $this->assertContains('hacer-un-cartel-con-ia', $slugs);
        $this->assertContains('hacer-una-infografia-con-ia', $slugs);
        $this->assertContains('hacer-una-redaccion-con-ia', $slugs);
        $this->assertContains('hacer-un-informe-con-ia', $slugs);
        $this->assertContains('hacer-un-examen-tipo-test-con-ia', $slugs);
        $this->assertContains('escribir-una-biografia-con-ia', $slugs);
        $this->assertContains('hacer-un-arbol-genealogico-con-ia', $slugs);
        $this->assertContains('crear-fondos-de-pantalla-con-ia', $slugs);
        $this->assertContains('escribir-una-carta-de-agradecimiento-con-ia', $slugs);
        $this->assertContains('ayudar-con-los-deberes-con-ia', $slugs);
        $this->assertContains('hacer-un-analisis-dafo-con-ia', $slugs);
        $this->assertContains('hacer-un-cuadrante-de-turnos-con-ia', $slugs);
        $this->assertContains('hacer-un-calendario-con-ia', $slugs);
        $this->assertContains('synthesia-vs-heygen', $slugs);
        $this->assertContains('perplexity-vs-chatgpt', $slugs);
        $this->assertContains('copilot-vs-chatgpt', $slugs);
        $this->assertContains('prompts-para-editar-fotos-con-ia', $slugs);
        $this->assertContains('chatgpt-siempre-te-da-la-razon', $slugs);
        $this->assertContains('chatgpt-no-funciona', $slugs);
        $this->assertContains('gemini-no-genera-imagenes', $slugs);
        $this->assertContains('cuanta-agua-y-energia-gasta-la-ia', $slugs);
        $this->assertContains('chatgpt-claude-y-gemini-para-ordenador', $slugs);
        $this->assertContains('hablar-con-chatgpt-por-voz', $slugs);
        $this->assertContains('que-es-nano-banana', $slugs);
        $this->assertContains('memoria-e-historial-de-chatgpt', $slugs);
        $this->assertContains('desactivar-gemini-en-el-movil', $slugs);
        $this->assertContains('usar-chatgpt-como-psicologo', $slugs);
        $this->assertContains('como-usar-elevenlabs', $slugs);
        $this->assertContains('clonar-tu-voz-con-ia', $slugs);
        $this->assertContains('doblar-un-video-con-ia', $slugs);
        $this->assertContains('declaracion-de-la-renta-con-ia', $slugs);
        $this->assertContains('invertir-en-bolsa-con-ia', $slugs);
        $this->assertContains('loteria-de-navidad-con-ia', $slugs);
        $this->assertContains('contabilidad-con-ia', $slugs);
        $this->assertContains('borrar-personas-de-una-foto-con-ia', $slugs);
        $this->assertContains('pasar-una-foto-a-texto-con-ia', $slugs);
        $this->assertContains('convertir-una-imagen-a-vector', $slugs);
        $this->assertContains('que-la-ia-escriba-como-un-humano', $slugs);
        $this->assertContains('ia-para-redes-sociales', $slugs);
        $this->assertContains('traducir-con-ia', $slugs);
        $this->assertContains('prompts-para-diseno-grafico', $slugs);
        $this->assertContains('migracion-web-sin-perder-seo', $slugs);
        $this->assertContains('skills-de-ia-mas-virales', $slugs);

        foreach (Guides::all() as $guide) {
            $response = $this->get(route('guides.show', ['slug' => $guide['slug']]));
            $response->assertOk();

            $html = $response->getContent();

            // El SEO se emite en servidor: canonical, description y JSON-LD de Article.
            $this->assertStringContainsString('rel="canonical"', $html, $guide['slug']);
            $this->assertStringContainsString('"@type":"Article"', $html, $guide['slug']);
            $this->assertStringContainsString('"@type":"FAQPage"', $html, $guide['slug']);

            // Cada ancla del índice existe como id en el cuerpo.
            foreach (array_keys($guide['toc'] ?? []) as $anchor) {
                $this->assertStringContainsString('id="'.$anchor.'"', $guide['body'], "{$guide['slug']}#{$anchor}");
            }

            // Ningún enlace interno a una guía inexistente.
            preg_match_all('#href="/guias/([a-z0-9-]+)"#', $guide['body'].$guide['ctaBody'], $matches);
            foreach ($matches[1] as $target) {
                $this->assertNotNull(Guides::find($target), "{$guide['slug']} enlaza a /guias/{$target}, que no existe");
            }
        }
    }

    /**
     * Las guías son contenido editorial: su description la escribimos nosotros,
     * así que no hay excusa para servirla recortada. Google corta por ancho en
     * píxeles (~155 caracteres en escritorio, ~115 en móvil), de modo que el
     * gancho tiene que caber en los primeros 115.
     */
    public function test_ninguna_guia_sirve_la_description_recortada(): void
    {
        foreach (Guides::all() as $guide) {
            $servida = Seo::normalize(['description' => $guide['description']])['description'];

            $this->assertStringEndsNotWith('…', $servida, "la description de {$guide['slug']} se sirve recortada");
            $this->assertSame($guide['description'], $servida, $guide['slug']);
        }
    }

    /**
     * El <title> se sirve con el sufijo de marca, así que lo que Google
     * recorta es `seoTitle` + ' | ia-skills'. Seo::TITLE_MAX existía como
     * constante sin que nada la comprobara, y 17 guías servían el title
     * truncado en resultados.
     */
    public function test_ninguna_guia_sirve_el_title_por_encima_del_limite(): void
    {
        foreach (Guides::all() as $guide) {
            $servido = Seo::normalize(['title' => $guide['seoTitle'] ?? $guide['title']])['title'];

            $this->assertLessThanOrEqual(
                Seo::TITLE_MAX,
                mb_strlen($servido),
                "el title de {$guide['slug']} ocupa ".mb_strlen($servido)." caracteres: «{$servido}»"
            );
        }
    }

    public function test_new_guides_are_listed_in_the_sitemap_and_llms_txt(): void
    {
        $sitemap = $this->get('/sitemap-guias.xml')->assertOk()->getContent();
        $llms = $this->get('/llms.txt')->assertOk()->getContent();

        foreach (['quitar-la-ia-de-google', 'dots-de-chatgpt', 'limites-de-chatgpt-claude-y-gemini', 'quitar-muse-de-whatsapp', 'quitar-copilot-de-windows-y-office', 'pasar-de-chatgpt-a-claude-o-gemini', 'prompts-para-arquitectura', 'prompts-para-abogados', 'prompts-para-notebooklm', 'carnaval-con-ia', 'san-valentin-con-ia', 'que-es-un-skill-de-ia', 'agent-skills-estandar-abierto', 'usar-ia-sin-filtrar-datos-de-clientes', 'medir-si-la-ia-ahorra-tiempo', 'ai-act-obligaciones-empresas', 'ia-en-excel-y-google-sheets', 'ia-para-reuniones-y-actas', 'presentaciones-con-ia', 'resumir-documentos-largos-con-ia', 'errores-al-usar-ia-en-el-trabajo', 'alucinaciones-de-la-ia', 'se-nota-si-un-texto-lo-escribe-una-ia', 'cv-y-carta-de-presentacion-con-ia', 'agentes-de-escritorio-cowork-chatgpt-work', 'que-tareas-de-tu-profesion-automatiza-la-ia', 'gemini-notebook-antes-notebooklm', 'ia-local-privada-en-tu-ordenador', 'imagenes-con-ia-derechos-y-uso-comercial', 'automatizar-sin-programar-n8n-make-zapier', 'va-la-ia-a-sustituir-mi-trabajo', 'microsoft-365-copilot-en-el-trabajo', 'escribir-contenido-seo-con-ia', 'entrevista-de-trabajo-con-ia', 'ia-para-autonomos-y-pymes', 'crear-tu-herramienta-con-ia-sin-programar', 'estafas-con-ia-deepfakes-y-suplantacion', 'ventana-de-contexto-conversaciones-largas', 'aprender-ia-desde-cero-plan-de-30-dias', 'video-y-audio-con-ia-en-el-trabajo', 'ai-overviews-caida-de-clics', 'keyword-research-con-ia', 'medir-el-trafico-de-ia', 'auditoria-seo-tecnica', 'chatbot-de-atencion-al-cliente-con-ia', 'eeat-experiencia-contenido-con-ia', 'datos-estructurados-para-ia', 'seo-programatico-con-ia', 'seo-local-con-ia', 'llms-txt-sirve-para-algo', 'enlazado-interno-y-arquitectura-web', 'actualizar-contenido-antiguo-con-ia', 'menciones-de-marca-y-enlaces', 'que-es-jev-modelo-system-one', 'autoridad-tematica-y-clusters-de-contenido', 'canibalizacion-de-keywords', 'diagnosticar-caida-de-trafico-seo', 'intencion-de-busqueda-en-seo', 'paginas-que-google-no-indexa', 'migracion-web-sin-perder-seo', 'google-search-console-guia', 'modo-ia-de-google', 'titulos-y-meta-descriptions-que-consiguen-clics', 'google-discover-como-aparecer', 'seo-para-tiendas-online', 'posicionar-una-web-nueva-en-google', 'prompts-para-diseno-grafico', 'robots-txt-y-bots-de-ia', 'herramientas-seo-gratis', 'analisis-de-competencia-seo', 'ia-para-profesores', 'estudiar-con-ia', 'tfg-con-ia', 'crear-imagenes-con-ia', 'herramientas-de-ia-gratis', 'como-usar-chatgpt', 'como-usar-gemini', 'ia-para-redes-sociales', 'traducir-con-ia', 'como-usar-claude', 'como-usar-perplexity', 'que-es-la-inteligencia-artificial', 'como-usar-deepseek', 'ia-para-programar', 'cursos-de-inteligencia-artificial', 'como-usar-grok', 'crear-musica-con-ia', 'chatgpt-vs-gemini', 'meta-ai-en-whatsapp', 'aprender-ingles-con-ia', 'editar-fotos-con-ia', 'cual-es-la-mejor-ia', 'vale-la-pena-pagar-chatgpt-plus', 'crear-una-pagina-web-con-ia', 'crear-videos-con-ia', 'pasar-audio-a-texto-con-ia', 'crear-un-logo-con-ia', 'como-usar-copilot', 'plan-de-negocio-con-ia', 'foto-de-perfil-profesional-con-ia', 'planificar-un-viaje-con-ia', 'resumir-videos-de-youtube-con-ia', 'decorar-tu-casa-con-ia', 'convertir-texto-a-voz-con-ia', 'resolver-problemas-de-matematicas-con-ia', 'menu-semanal-con-ia', 'plan-de-entrenamiento-con-ia', 'escribir-un-libro-con-ia', 'escribir-un-discurso-con-ia', 'mejorar-perfil-de-linkedin-con-ia', 'crear-un-cuento-infantil-con-ia', 'crear-un-podcast-con-ia', 'skills-de-ia-mas-virales', 'ganar-dinero-con-ia', 'mapas-mentales-y-esquemas-con-ia', 'crear-un-avatar-con-ia', 'restaurar-fotos-antiguas-con-ia', 'trabajar-en-inteligencia-artificial', 'disenar-un-tatuaje-con-ia', 'preparar-oposiciones-con-ia', 'felicitar-la-navidad-con-ia', 'comprar-con-ia-black-friday', 'detectar-imagenes-hechas-con-ia', 'ideas-de-regalo-y-amigo-invisible-con-ia', 'escribir-una-reclamacion-con-ia', 'crear-stickers-con-ia', 'presupuesto-personal-y-ahorro-con-ia', 'buscar-trabajo-con-ia', 'disfraz-de-halloween-con-ia', 'corregir-ortografia-con-ia', 'parafrasear-textos-con-ia', 'revisar-un-contrato-con-ia', 'escribir-un-poema-con-ia', 'organizar-tu-tiempo-con-ia', 'dibujos-para-colorear-con-ia', 'felicitar-un-cumpleanos-con-ia', 'nombre-para-tu-negocio-con-ia', 'hacer-invitaciones-con-ia', 'contar-calorias-con-ia', 'mejorar-calidad-de-una-foto-con-ia', 'crear-un-comic-con-ia', 'carta-a-los-reyes-magos-con-ia', 'crear-un-videojuego-con-ia', 'convertir-una-foto-en-dibujo-con-ia', 'interpretar-una-analitica-con-ia', 'escribir-una-carta-de-amor-con-ia', 'carta-de-baja-voluntaria-con-ia', 'identificar-plantas-con-ia', 'resumir-un-libro-con-ia', 'entender-tu-nomina-con-ia', 'mensaje-de-pesame-con-ia', 'carta-de-recomendacion-con-ia', 'quitar-el-fondo-de-una-foto-con-ia', 'nombre-para-un-bebe-con-ia', 'pedir-un-aumento-de-sueldo-con-ia', 'animar-una-foto-con-ia', 'propositos-de-ano-nuevo-con-ia', 'carta-de-motivacion-con-ia', 'fotos-de-navidad-con-ia', 'menu-de-navidad-con-ia', 'comentario-de-texto-con-ia', 'citar-en-apa-con-ia', 'mensaje-de-despedida-con-ia', 'hacer-un-cartel-con-ia', 'hacer-una-infografia-con-ia', 'hacer-una-redaccion-con-ia', 'hacer-un-informe-con-ia', 'hacer-un-examen-tipo-test-con-ia', 'escribir-una-biografia-con-ia', 'hacer-un-arbol-genealogico-con-ia', 'crear-fondos-de-pantalla-con-ia', 'escribir-una-carta-de-agradecimiento-con-ia', 'ayudar-con-los-deberes-con-ia', 'hacer-un-analisis-dafo-con-ia', 'hacer-un-cuadrante-de-turnos-con-ia', 'hacer-un-calendario-con-ia', 'synthesia-vs-heygen', 'perplexity-vs-chatgpt', 'copilot-vs-chatgpt', 'prompts-para-editar-fotos-con-ia', 'chatgpt-siempre-te-da-la-razon', 'que-la-ia-escriba-como-un-humano', 'chatgpt-no-funciona', 'gemini-no-genera-imagenes', 'cuanta-agua-y-energia-gasta-la-ia', 'chatgpt-claude-y-gemini-para-ordenador', 'hablar-con-chatgpt-por-voz', 'que-es-nano-banana', 'memoria-e-historial-de-chatgpt', 'desactivar-gemini-en-el-movil', 'usar-chatgpt-como-psicologo', 'como-usar-elevenlabs', 'clonar-tu-voz-con-ia', 'doblar-un-video-con-ia', 'declaracion-de-la-renta-con-ia', 'invertir-en-bolsa-con-ia', 'contabilidad-con-ia', 'borrar-personas-de-una-foto-con-ia', 'pasar-una-foto-a-texto-con-ia', 'convertir-una-imagen-a-vector', 'conectar-ia-skills-a-claude', 'loteria-de-navidad-con-ia', 'claude-max-vs-chatgpt-pro'] as $slug) {
            $this->assertStringContainsString("/guias/{$slug}", $sitemap, $slug);
            $this->assertStringContainsString("/guias/{$slug}", $llms, $slug);
        }
    }
}
