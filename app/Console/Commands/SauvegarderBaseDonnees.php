<?php

namespace App\Console\Commands;

use App\Services\SauvegardeBaseService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:sauvegarder-base-donnees')]
#[Description('Crée une sauvegarde automatique de la base MySQL')]
class SauvegarderBaseDonnees extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(SauvegardeBaseService $service): int
    {
        try {
            $sauvegarde = $service->creer('automatique');
            $this->info("Sauvegarde créée : {$sauvegarde->nom}");

            return self::SUCCESS;
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
