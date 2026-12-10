<?php

namespace App\Services;

use App\Models\ParametreApplication;
use App\Models\Sauvegarde;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\Process\Process;

class SauvegardeBaseService
{
    public function creer(string $type, ?User $user = null): Sauvegarde
    {
        $this->verifierConfigurationMysql();

        $nom = sprintf(
            'jikaze-%s-%s.sql',
            $type,
            now()->format('Ymd-His')
        );
        $relativePath = 'backups/'.$nom;
        $absolutePath = Storage::disk('local')->path($relativePath);
        File::ensureDirectoryExists(dirname($absolutePath));

        $sauvegarde = Sauvegarde::create([
            'nom' => $nom,
            'chemin' => $relativePath,
            'type' => $type,
            'statut' => 'en_cours',
            'created_by' => $user?->id,
            'started_at' => now(),
        ]);

        $process = new Process(
            [
                $this->executable('mysql_dump', 'mysqldump'),
                '--host='.$this->mysqlConfig('host'),
                '--port='.$this->mysqlConfig('port'),
                '--user='.$this->mysqlConfig('username'),
                '--single-transaction',
                '--routines',
                '--triggers',
                '--events',
                $this->mysqlConfig('database'),
            ],
            null,
            [
                'MYSQL_PWD' => (string) $this->mysqlConfig('password'),
            ]
        );
        $process->setTimeout(config('backup.timeout'));

        $sql = '';
        $process->run(function (string $type, string $buffer) use (&$sql): void {
            if ($type === Process::OUT) {
                $sql .= $buffer;
            }
        });

        if (! $process->isSuccessful()) {
            $this->marquerEchec($sauvegarde, $process->getErrorOutput());
            throw new RuntimeException('La sauvegarde MySQL a échoué.');
        }

        File::put($absolutePath, $sql);

        $sauvegarde->update([
            'taille' => filesize($absolutePath) ?: 0,
            'statut' => 'reussie',
            'completed_at' => now(),
        ]);

        app(JournalActiviteService::class)->enregistrer(
            $user,
            'création sauvegarde',
            'Sauvegardes',
            'Sauvegarde MySQL créée.',
            ['sauvegarde_id' => $sauvegarde->id, 'type' => $type]
        );

        $this->appliquerRetention();

        return $sauvegarde->fresh();
    }

    public function restaurer(Sauvegarde $sauvegarde, ?User $user = null): void
    {
        $this->verifierConfigurationMysql();

        if ($sauvegarde->statut !== 'reussie') {
            throw new RuntimeException('Cette sauvegarde ne peut pas être restaurée.');
        }

        $absolutePath = Storage::disk('local')->path($sauvegarde->chemin);

        if (! is_file($absolutePath)) {
            throw new RuntimeException('Le fichier de sauvegarde est introuvable.');
        }

        $this->creer('securite', $user);

        $stream = fopen($absolutePath, 'rb');

        if ($stream === false) {
            throw new RuntimeException('Impossible de lire le fichier de sauvegarde.');
        }

        $process = new Process(
            [
                $this->executable('mysql_client', 'mysql'),
                '--host='.$this->mysqlConfig('host'),
                '--port='.$this->mysqlConfig('port'),
                '--user='.$this->mysqlConfig('username'),
                $this->mysqlConfig('database'),
            ],
            null,
            [
                'MYSQL_PWD' => (string) $this->mysqlConfig('password'),
            ]
        );
        $process->setTimeout(config('backup.timeout'));
        $process->setInput($stream);
        $process->run();
        fclose($stream);

        if (! $process->isSuccessful()) {
            throw new RuntimeException('La restauration MySQL a échoué.');
        }

        app(JournalActiviteService::class)->enregistrer(
            $user,
            'restauration sauvegarde',
            'Sauvegardes',
            'Restauration MySQL effectuée.',
            ['sauvegarde_id' => $sauvegarde->id]
        );
    }

    public function chemin(Sauvegarde $sauvegarde): string
    {
        return Storage::disk('local')->path($sauvegarde->chemin);
    }

    private function appliquerRetention(): void
    {
        $retention = (int) ParametreApplication::valueFor(
            'backup_retention_days',
            (string) config('backup.retention_days')
        );
        $dateLimite = now()->subDays(max(1, $retention));

        Sauvegarde::query()
            ->where('statut', 'reussie')
            ->where('created_at', '<', $dateLimite)
            ->get()
            ->each(function (Sauvegarde $sauvegarde): void {
                $chemin = Storage::disk('local')->path($sauvegarde->chemin);

                if (is_file($chemin)) {
                    unlink($chemin);
                }

                $sauvegarde->delete();
            });
    }

    private function marquerEchec(Sauvegarde $sauvegarde, string $erreur): void
    {
        $sauvegarde->update([
            'statut' => 'echouee',
            'erreur' => mb_substr($erreur, 0, 2000),
            'completed_at' => now(),
        ]);
    }

    private function verifierConfigurationMysql(): void
    {
        if (config('database.default') !== 'mysql') {
            throw new RuntimeException('Les sauvegardes nécessitent une connexion MySQL.');
        }
    }

    private function mysqlConfig(string $key): string
    {
        return (string) config("database.connections.mysql.$key");
    }

    private function executable(string $configKey, string $fallback): string
    {
        $configured = config("backup.$configKey");

        if (is_string($configured) && $configured !== '') {
            return $configured;
        }

        $xamppExecutable = 'C:\\xampp\\mysql\\bin\\'.$fallback.'.exe';

        return is_file($xamppExecutable) ? $xamppExecutable : $fallback;
    }
}
