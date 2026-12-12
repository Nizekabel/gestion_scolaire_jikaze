<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

abstract class CahierCotesTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        if (
            config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
        ) {
            throw new \RuntimeException(
                'Les tests du cahier de côtes doivent utiliser SQLite en mémoire.'
            );
        }

        DB::purge('sqlite');

        // Keep this test database limited to the schema used by the gradebook.
        $migrations = [
            '0001_01_01_000000_create_users_table.php',
            '2026_12_10_084802_add_username_to_users_table.php',
            '2026_12_10_122906_add_role_and_account_fields_to_users_table.php',
            '2026_12_10_123512_create_affectations_enseignants_table.php',
            '2026_12_10_123932_add_student_account_fields_to_users_table.php',
            '2026_12_10_124318_create_journaux_activites_table.php',
            '2026_12_10_124627_create_sauvegardes_table.php',
            '2026_12_10_134039_create_notifications_table.php',
            '2026_12_10_134416_create_parametres_application_table.php',
            '2026_12_12_054924_add_avatar_path_to_users_table.php',
            '2026_12_08_112128_create_sections_table.php',
            '2026_12_08_112142_create_options_table.php',
            '2026_12_08_112152_create_niveaux_table.php',
            '2026_12_08_112204_create_classes_table.php',
            '2026_12_08_115649_create_eleves_table.php',
            '2026_12_08_140502_create_annee_scolaires_table.php',
            '2026_12_08_140752_create_inscriptions_table.php',
            '2026_12_08_175430_add_statut_to_inscriptions_table.php',
            '2026_12_09_113942_create_matieres_table.php',
            '2026_12_09_120539_creer_tables_liaison_matieres_niveaux_options.php',
            '2026_12_09_141607_create_periode_scolaires_table.php',
            '2026_12_09_161241_create_evaluations_table.php',
            '2026_12_09_163914_create_notes_table.php',
            '2026_12_09_183836_add_conversion_sur_dix_to_matieres_table.php',
        ];

        foreach ($migrations as $migration) {
            $exitCode = Artisan::call('migrate', [
                '--path' => [base_path("database/migrations/{$migration}")],
                '--realpath' => true,
                '--force' => true,
            ]);

            if ($exitCode !== 0) {
                throw new \RuntimeException(Artisan::output());
            }
        }
    }
}
