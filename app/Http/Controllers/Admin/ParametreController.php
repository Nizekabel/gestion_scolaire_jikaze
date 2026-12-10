<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParametreApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParametreController extends Controller
{
    private const PARAMETRES = [
        'nom_etablissement' => [
            'label' => 'Nom de l’établissement',
            'description' => 'Nom affiché dans l’application.',
            'type' => 'text',
            'default' => 'Institut JIKAZE',
        ],
        'adresse_etablissement' => [
            'label' => 'Adresse',
            'description' => 'Adresse de l’établissement.',
            'type' => 'text',
            'default' => 'Kiwanja, quartier Buturande',
        ],
        'telephone_etablissement' => [
            'label' => 'Téléphone',
            'description' => 'Téléphone de contact.',
            'type' => 'text',
            'default' => '',
        ],
        'email_etablissement' => [
            'label' => 'Adresse e-mail',
            'description' => 'Adresse e-mail de contact.',
            'type' => 'email',
            'default' => '',
        ],
        'backup_retention_days' => [
            'label' => 'Conservation des sauvegardes',
            'description' => 'Nombre de jours avant suppression automatique.',
            'type' => 'integer',
            'default' => '30',
        ],
    ];

    public function edit(): View
    {
        $parametres = collect(self::PARAMETRES)->map(function (array $definition, string $key): array {
            return array_merge($definition, [
                'cle' => $key,
                'valeur' => ParametreApplication::valueFor($key, $definition['default']),
            ]);
        });

        return view('admin.parametres.edit', compact('parametres'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom_etablissement' => ['required', 'string', 'max:255'],
            'adresse_etablissement' => ['nullable', 'string', 'max:255'],
            'telephone_etablissement' => ['nullable', 'string', 'max:50'],
            'email_etablissement' => ['nullable', 'email', 'max:255'],
            'backup_retention_days' => ['required', 'integer', 'min:1', 'max:3650'],
        ]);

        foreach (self::PARAMETRES as $key => $definition) {
            ParametreApplication::updateOrCreate(
                ['cle' => $key],
                [
                    'valeur' => (string) ($data[$key] ?? ''),
                    'description' => $definition['description'],
                    'type' => $definition['type'],
                ]
            );
        }

        return redirect()
            ->route('settings.edit')
            ->with('success', 'Les paramètres généraux ont été enregistrés.');
    }
}
