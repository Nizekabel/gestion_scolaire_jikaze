<?php

namespace App\Services;

use App\Models\ParametreApplication;
use App\Models\Sauvegarde;
use App\Models\User;
use Illuminate\Support\Facades\DB;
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

        $process = $this->executerMysqldump();
        $sql = null;
        $erreur = null;

        if ($process->isSuccessful()) {
            $sql = $process->getOutput();
        } else {
            $erreur = trim($process->getErrorOutput())
                ?: trim($process->getOutput())
                ?: 'Erreur inconnue de mysqldump.';

            try {
                $sql = $this->creerSauvegardeAvecPdo();
                $erreur = null;
            } catch (\Throwable $exception) {
                $erreur .= ' Fallback PDO : '.$exception->getMessage();
            }
        }

        if ($sql === null || $sql === '') {
            $this->marquerEchec($sauvegarde, $erreur);
            throw new RuntimeException('La sauvegarde MySQL a échoué : '.$this->messageErreur($erreur));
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

    private function executerMysqldump(): Process
    {
        $hosts = [$this->mysqlConfig('host')];

        if (in_array(strtolower($hosts[0]), ['localhost', '127.0.0.1'], true)) {
            $hosts = ['localhost', '127.0.0.1'];
        }

        $hosts = array_values(array_unique($hosts));
        $dernierProcess = null;

        foreach ($hosts as $host) {
            $process = new Process(
                [
                    $this->executable('mysql_dump', 'mysqldump'),
                    '--protocol=tcp',
                    '--host='.$host,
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
            $process->run();
            $dernierProcess = $process;

            if ($process->isSuccessful()) {
                return $process;
            }
        }

        return $dernierProcess ?? throw new RuntimeException(
            'Aucune configuration de connexion MySQL n’a pu être utilisée.'
        );
    }

    private function messageErreur(string $erreur): string
    {
        $erreur = preg_replace('/\s+/', ' ', trim($erreur)) ?? 'Erreur inconnue';

        return mb_substr($erreur, 0, 500);
    }

    private function creerSauvegardeAvecPdo(): string
    {
        $connection = DB::connection('mysql');
        $pdo = $connection->getPdo();
        $sql = [
            'SET FOREIGN_KEY_CHECKS=0;',
            'SET UNIQUE_CHECKS=0;',
            'SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";',
        ];

        $tables = $connection->select('SHOW FULL TABLES');

        foreach ($tables as $row) {
            $values = array_values((array) $row);
            $nomTable = (string) $values[0];
            $typeTable = strtoupper((string) ($values[1] ?? 'BASE TABLE'));
            $nomTableSql = '`'.str_replace('`', '``', $nomTable).'`';

            if ($typeTable === 'VIEW') {
                $creation = $connection->selectOne(
                    'SHOW CREATE VIEW '.$nomTableSql
                );
                $createSql = $creation->{'Create View'} ?? null;

                if (is_string($createSql)) {
                    $sql[] = 'DROP VIEW IF EXISTS '.$nomTableSql.';';
                    $sql[] = $createSql.';';
                }

                continue;
            }

            $creation = $connection->selectOne(
                'SHOW CREATE TABLE '.$nomTableSql
            );
            $createSql = $creation->{'Create Table'} ?? null;

            if (! is_string($createSql)) {
                throw new RuntimeException("Impossible de lire la structure de la table {$nomTable}.");
            }

            $sql[] = 'DROP TABLE IF EXISTS '.$nomTableSql.';';
            $sql[] = $createSql.';';

            $rows = $connection->select('SELECT * FROM '.$nomTableSql);

            foreach (array_chunk($rows, 500) as $batch) {
                $columns = array_keys((array) $batch[0]);
                $columnsSql = implode(', ', array_map(
                    fn (string $column): string => '`'.str_replace('`', '``', $column).'`',
                    $columns
                ));
                $valuesSql = [];

                foreach ($batch as $row) {
                    $rowValues = [];

                    foreach ($columns as $column) {
                        $value = (array) $row;
                        $rowValues[] = $this->sqlValue($pdo, $value[$column] ?? null);
                    }

                    $valuesSql[] = '('.implode(', ', $rowValues).')';
                }

                $sql[] = 'INSERT INTO '.$nomTableSql.' ('.$columnsSql.') VALUES '.implode(', ', $valuesSql).';';
            }
        }

        $sql[] = 'SET FOREIGN_KEY_CHECKS=1;';
        $sql[] = 'SET UNIQUE_CHECKS=1;';

        return implode("\n", $sql)."\n";
    }

    private function sqlValue(\PDO $pdo, mixed $value): string
    {
        if ($value === null) {
            return 'NULL';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_resource($value)) {
            $value = stream_get_contents($value);
        }

        if (is_string($value)) {
            return $pdo->quote($value);
        }

        return $pdo->quote((string) $value);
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
