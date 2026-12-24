<?php

use App\Models\NewsletterSubscriber;
use App\Models\OAuthAuthCode;
use App\Models\OAuthClient;
use App\Models\OAuthToken;
use App\Models\PageView;
use App\Support\McpUsage;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Resumen semanal. Necesita el cron del scheduler en el servidor:
// * * * * * cd /var/www/ia-skills && php artisan schedule:run >> /dev/null 2>&1
Schedule::command('newsletter:weekly')
    ->weeklyOn(1, '8:00')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onOneServer();

// Avisa a Bing (IndexNow) de las fichas y guías nuevas o corregidas. Así
// entran también las que publica la comunidad entre un deploy y otro.
Schedule::command('indexnow:submit')
    ->hourly()
    ->withoutOverlapping()
    ->onOneServer();

// Uso real de cada ficha: ordena portada, profesiones, buscador y ranking.
Schedule::command('skills:popularity')
    ->dailyAt('4:30')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onOneServer();

// Devuelve a Google las fichas fuera de él (skills.google_noindex) que han
// empezado a usarse. Nunca saca fichas nuevas: eso solo se hace a mano.
Schedule::command('skills:google-index', ['--apply', '--only-include'])
    ->weeklyOn(0, '5:00')
    ->timezone('Europe/Madrid')
    ->withoutOverlapping()
    ->onOneServer();

// Borra las suscripciones sin confirmar y las bajas a los 30 días, como
// promete la política de privacidad (NewsletterSubscriber::prunable()).
Schedule::command('model:prune', ['--model' => [NewsletterSubscriber::class, PageView::class, OAuthAuthCode::class, OAuthToken::class, OAuthClient::class]])
    ->daily()
    ->onOneServer();

// Estadísticas del conector MCP: 25 meses, como dice la política de privacidad.
Schedule::call(fn () => McpUsage::prune())
    ->name('mcp-usage-prune')
    ->daily()
    ->onOneServer();
