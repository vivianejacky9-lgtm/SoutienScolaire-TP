<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FicheSuivi extends Model
{
    use HasFactory;

    protected $fillable = [
        'seance_id',
        'contenu_travaille',
        'devoirs',
        'observations',
        'eleve_present',
    ];

    public function seance()
    {
        return $this->belongsTo(Seance::class);
    }
}