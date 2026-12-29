<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProfilRepetiteur extends Model
{
    protected $fillable = [
        'user_id', 
        'matieres', 
        'niveaux', 
        'diplomes', 
        'diplome_verifie', 
        'tarif_horaire', 
        'disponibilites', 
        'latitude', 
        'longitude', 
        'adresse'
    ];

    protected $casts = [
        'matieres' => 'array', 
        'niveaux' => 'array', 
        'diplomes' => 'array', 
        'disponibilites' => 'array'
        'diplome_verifie' => 'boolean',
    ];

    public function user() { 
        return $this->belongsTo(User::class); 
    }

    public function seances() { 
        return $this->hasMany(Seance::class); 
    }

    public function paiements() { 
        return $this->hasMany(Paiement::class); 
    }
}
