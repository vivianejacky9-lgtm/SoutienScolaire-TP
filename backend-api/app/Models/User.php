<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\ProfilRepetiteur;
use App\Models\Seance;
use App\Models\Paiement;

#[Fillable(['name', 'email', 'password', 'role', 'telephone', 'actif'])]
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    public function profilRepetiteur()
    {
        return $this->hasOne(ProfilRepetiteur::class);
    }

    public function seancesEleve()
    {
        return $this->hasMany(Seance::class, 'eleve_id');
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
