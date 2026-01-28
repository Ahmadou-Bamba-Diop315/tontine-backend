<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paiement;
use App\Models\Membre;

class PaiementController extends Controller
{
    public function store(Request $request)
    {
        // 1️⃣ Validation des données envoyées par Angular
        $request->validate([
            'id_tontine'   => 'required|exists:tontines,id',
            'montant'      => 'required|integer|min:1',
            'date_paiement'=> 'required|date'
        ]);

        // 2️⃣ Récupérer l’utilisateur connecté
        $utilisateur = $request->user();

        // 3️⃣ Vérifier que l’utilisateur est membre de la tontine
        $estMembre = Membre::where('id_utilisateur', $utilisateur->id)
            ->where('id_tontine', $request->id_tontine)
            ->exists();

        if (!$estMembre) {
            return response()->json([
                'message' => 'Vous n’êtes pas membre de cette tontine'
            ], 403);
        }

        // 4️⃣ Enregistrement du paiement
        $paiement = Paiement::create([
            'id_utilisateur' => $utilisateur->id,
            'id_tontine'     => $request->id_tontine,
            'montant'        => $request->montant,
            'date_paiement'  => $request->date_paiement,
            'statut'         => 'paye'
        ]);

        // 5️⃣ Réponse API
        return response()->json([
            'success' => true,
            'message' => 'Paiement enregistré avec succès',
            'data'    => $paiement
        ], 201);
    }
    public function index(Request $request, $id)
{
    $query = Paiement::with('utilisateur')
        ->where('id_tontine', $id);

    // Filtre par utilisateur
    if ($request->filled('utilisateur_id')) {
        $query->where('id_utilisateur', $request->utilisateur_id);
    }

    // Filtre par période
    if ($request->filled('debut') && $request->filled('fin')) {
        $query->whereBetween('date_paiement', [
            $request->debut,
            $request->fin
        ]);
    }

    $paiements = $query
        ->orderBy('date_paiement', 'desc')
        ->get();

    return response()->json([
        'success' => true,
        'total' => $paiements->count(),
        'data' => $paiements
    ]);
}
}
