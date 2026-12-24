<?php

namespace App\Console\Commands;

use App\Support\Popularity;
use Illuminate\Console\Command;

/** Recalcula el uso real de las fichas (App\Support\Popularity). */
class SkillPopularityCommand extends Command
{
    protected $signature = 'skills:popularity';

    protected $description = 'Actualiza la puntuación de uso real que ordena el catálogo';

    public function handle(): int
    {
        $this->info('Fichas con la puntuación actualizada: '.Popularity::refresh().'.');

        return self::SUCCESS;
    }
}
