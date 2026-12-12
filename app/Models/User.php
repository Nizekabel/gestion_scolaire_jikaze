<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name',
    'username',
    'email',
    'avatar_path',
    'password',
    'role',
    'is_active',
    'eleve_id',
    'must_change_password',
    'last_login_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
        ];
    }

    public function hasRole(UserRole ...$roles): bool
    {
        return $this->is_active
            && $this->role instanceof UserRole
            && in_array($this->role, $roles, true);
    }

    public function affectationsEnseignants(): HasMany
    {
        return $this->hasMany(AffectationEnseignant::class);
    }

    public function classesAffectees(): BelongsToMany
    {
        return $this->belongsToMany(
            Classe::class,
            'affectations_enseignants',
            'user_id',
            'classe_id'
        )->withPivot('matiere_id')->withTimestamps()->distinct();
    }

    public function matieresAffectees(): BelongsToMany
    {
        return $this->belongsToMany(
            Matiere::class,
            'affectations_enseignants',
            'user_id',
            'matiere_id'
        )->withPivot('classe_id')->withTimestamps()->distinct();
    }

    public function estAffecteA(int $classeId, int $matiereId): bool
    {
        return $this->affectationsEnseignants()
            ->where('classe_id', $classeId)
            ->where('matiere_id', $matiereId)
            ->exists();
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class);
    }

    public function avatarUrl(): ?string
    {
        if (! $this->avatar_path) {
            return null;
        }

        return Storage::disk('public')->url($this->avatar_path);
    }
}
