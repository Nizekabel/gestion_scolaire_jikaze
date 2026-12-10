<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParametreApplication extends Model
{
    protected $table = 'parametres_application';

    protected $fillable = [
        'cle',
        'valeur',
        'description',
        'type',
    ];

    public static function valueFor(string $key, ?string $default = null): ?string
    {
        return static::query()
            ->where('cle', $key)
            ->value('valeur') ?? $default;
    }
}
