<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Seance extends Model
{
    use HasFactory;

    protected $fillable = [
        'profil_repetiteur_id',
        'eleve_id',
        'date_heure',
        'statut',
    ];

    public function profilRepetiteur()
    {
        return $this->belongsTo(ProfilRepetiteur::class);
    }

    public function eleve()
    {
        return $this->belongsTo(User::class, 'eleve_id');
    }

    public function ficheSuivi()
    {
        return $this->hasOne(FicheSuivi::class);
    }
}
