<?php

namespace App;

enum UserRole: string
{
    case Administrator = 'admin';
    case Prefect = 'prefect';
    case Secretary = 'secretary';
    case Teacher = 'teacher';
    case Accountant = 'accountant';
    case Student = 'student';

    public function label(): string
    {
        return match ($this) {
            self::Administrator => 'Administrateur',
            self::Prefect => 'Préfet',
            self::Secretary => 'Secrétaire',
            self::Teacher => 'Enseignant',
            self::Accountant => 'Comptable',
            self::Student => 'Élève',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $role): array => [$role->value => $role->label()])
            ->all();
    }
}
