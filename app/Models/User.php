<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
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
            'password' => 'hashed',
        ];
    }

    // ==================== RELATIONS FamiBudget ====================

    /**
     * La famille dont cet utilisateur est le propriétaire (créateur)
     */
    public function ownedFamily()
    {
        return $this->hasOne(Family::class, 'owner_id');
    }

    /**
     * Le profil "membre" de cet utilisateur dans une famille
     * (permet à un utilisateur d'être lié à sa fiche membre)
     */
    public function member()
    {
        return $this->hasOne(Member::class);
    }

    /**
     * Toutes les familles auxquelles cet utilisateur appartient (via la table members)
     * Utile si un utilisateur peut faire partie de plusieurs familles
     */
    public function families()
    {
        return $this->belongsToMany(Family::class, 'members')
            ->withPivot('id', 'role', 'avatar', 'is_active')
            ->withTimestamps();
    }

    /**
     * Toutes les transactions créées par cet utilisateur
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
