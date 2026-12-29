<?php

namespace App\Http\Controllers;

use App\Models\Seance;
use Illuminate\Http\Request;

class SeanceController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'repetiteur') {
            $profil = $user->profilRepetiteur;
            if (!$profil) return response()->json([]);
            return $profil->seances()->with('eleve')->orderBy('date_heure')->get();
        }

        if ($user->role === 'eleve' || $user->role === 'parent') {
            return Seance::where('eleve_id', $user->id)
                ->with('profilRepetiteur.user')
                ->orderBy('date_heure')
                ->get();
        }

        return response()->json(['message' => 'Rôle non autorisé'], 403);
    }

    public function store(Request $request)
    {
        if (!in_array($request->user()->role, ['parent', 'eleve'])) {
            return response()->json(['message' => 'Seuls les parents/élèves peuvent réserver'], 403);
        }

        $data = $request->validate([
            'profil_repetiteur_id' => 'required|exists:profil_repetiteurs,id',
            'date_heure' => 'required|date|after:now',
        ]);

        $seance = Seance::create([
            'profil_repetiteur_id' => $data['profil_repetiteur_id'],
            'eleve_id' => $request->user()->id,
            'date_heure' => $data['date_heure'],
            'statut' => 'planifiee',
        ]);

        return response()->json($seance, 201);
    }

    public function updateStatut(Request $request, Seance $seance)
    {
        if ($request->user()->role !== 'repetiteur' || $seance->profilRepetiteur->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Non autorisé'], 403);
        }

        $data = $request->validate([
            'statut' => 'required|in:planifiee,terminee,annulee,absence',
        ]);

        $seance->update(['statut' => $data['statut']]);

        return response()->json($seance);
    }
}