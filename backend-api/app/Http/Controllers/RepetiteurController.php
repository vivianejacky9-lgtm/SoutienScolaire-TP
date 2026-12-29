<?php

namespace App\Http\Controllers;

use App\Models\ProfilRepetiteur;
use Illuminate\Http\Request;

class RepetiteurController extends Controller
{
    // F1 : Créer ou mettre à jour son profil
    public function upsertProfil(Request $request)
    {
        if ($request->user()->role !== 'repetiteur') {
            return response()->json(['message' => 'Réservé aux répétiteurs'], 403);
        }

        $data = $request->validate([
            'matieres' => 'required|array',
            'niveaux' => 'required|array',
            'diplomes' => 'required|array',
            'tarif_horaire' => 'required|numeric|min:0',
            'disponibilites' => 'required|array',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'adresse' => 'nullable|string',
        ]);

        $profil = ProfilRepetiteur::updateOrCreate(
            ['user_id' => $request->user()->id],
            $data
        );

        return response()->json($profil, 201);
    }

    // F2 : Recherche géolocalisée
    public function recherche(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'rayon_km' => 'nullable|numeric|min:1|max:100',
            'matiere' => 'nullable|string',
        ]);

        $lat = $request->latitude;
        $lng = $request->longitude;
        $rayon = $request->rayon_km ?? 10;

        // Formule Haversine en SQL
        $repetiteurs = ProfilRepetiteur::selectRaw("
                *, (6371 * acos(
                    cos(radians(?)) * cos(radians(latitude)) *
                    cos(radians(longitude) - radians(?)) +
                    sin(radians(?)) * sin(radians(latitude))
                )) AS distance
            ", [$lat, $lng, $lat])
            ->where('diplome_verifie', true)
            ->having('distance', '<=', $rayon)
            ->orderBy('distance')
            ->with('user:id,name,email,telephone')
            ->get();

        if ($request->matiere) {
            $repetiteurs = $repetiteurs->filter(function ($r) use ($request) {
                return in_array($request->matiere, $r->matieres);
            })->values();
        }

        return response()->json($repetiteurs);
    }
}