<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tontine;
use App\Models\Membre;
use Carbon\Carbon;
use App\Models\Paiement;
class TontineController extends Controller
{
    public function index()
    {
        $tontines = Tontine::all();

        return response()->json([
       'success' => true,
       'data' => $tontines
]);

    }
    public function show($id)
{
    $tontine = Tontine::find($id);

    if (!$tontine) {
        return response()->json([
            'message' => 'Tontine non trouvée'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $tontine
    ]);
    }
    public function membres($id)
{
    $tontine = Tontine::with('membres')->find($id);

    if (!$tontine) {
        return response()->json([
            'message' => 'Tontine non trouvée'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $tontine->membres
    ]);
}
public function paiements($id)
{
    $tontine = Tontine::find($id);

    if (!$tontine) {
        return response()->json([
            'message' => 'Tontine non trouvée'
        ], 404);
    }

    $paiements = Paiement::with('utilisateur')
        ->where('id_tontine', $id)
        ->orderBy('date_paiement', 'desc')
        ->get();

    return response()->json([
        'success' => true,
        'data' => $paiements
    ]);
}
public function statutPaiements($id)
{
    $tontine = Tontine::find($id);

    if (!$tontine) {
        return response()->json(['message' => 'Tontine non trouvée'], 404);
    }

    $dateAttendue = Carbon::parse($tontine->date_paiement);
    $aujourdhui = Carbon::now();

    $membres = Membre::with('utilisateur')
        ->where('id_tontine', $id)
        ->get();

    $paiements = Paiement::where('id_tontine', $id)
        ->whereDate('date_paiement', $dateAttendue)
        ->get()
        ->groupBy('id_utilisateur');

    $resultat = $membres->map(function ($membre) use ($paiements, $dateAttendue, $aujourdhui) {

        if ($paiements->has($membre->id_utilisateur)) {
            $statut = 'paye';
        } elseif ($aujourdhui->gt($dateAttendue)) {
            $statut = 'retard';
        } else {
            $statut = 'non_paye';
        }

        return [
            'utilisateur' => $membre->utilisateur,
            'statut' => $statut
        ];
    });

    return response()->json([
        'success' => true,
        'date_attendue' => $dateAttendue->toDateString(),
        'data' => $resultat
    ]);
}

public function totalEncaisse($id)
{
    $tontine = Tontine::find($id);

    if (!$tontine) {
        return response()->json([
            'message' => 'Tontine non trouvée'
        ], 404);
    }

    $total = Paiement::where('id_tontine', $id)
        ->where('statut', 'paye')
        ->sum('montant');

    $nombrePaiements = Paiement::where('id_tontine', $id)
        ->where('statut', 'paye')
        ->count();

    return response()->json([
        'success' => true,
        'tontine_id' => $id,
        'total_encaisse' => $total,
        'nombre_paiements' => $nombrePaiements
    ]);
}
public function statsParMembre($id)
{
    $tontine = Tontine::find($id);

    if (!$tontine) {
        return response()->json(['message' => 'Tontine non trouvée'], 404);
    }

    $dateAttendue = Carbon::parse($tontine->date_paiement);
    $aujourdhui = Carbon::now();

    $membres = Membre::with('utilisateur')
        ->where('id_tontine', $id)
        ->get();

    $stats = $membres->map(function ($membre) use ($id, $dateAttendue, $aujourdhui) {

        $paiements = Paiement::where('id_tontine', $id)
            ->where('id_utilisateur', $membre->id_utilisateur)
            ->where('statut', 'paye')
            ->get();

        $total = $paiements->sum('montant');
        $nombre = $paiements->count();

        if ($nombre > 0) {
            $statut = 'paye';
        } elseif ($aujourdhui->gt($dateAttendue)) {
            $statut = 'retard';
        } else {
            $statut = 'non_paye';
        }

        return [
            'utilisateur' => $membre->utilisateur,
            'total_paye' => $total,
            'nombre_paiements' => $nombre,
            'statut' => $statut
        ];
    });

    return response()->json([
        'success' => true,
        'tontine_id' => $id,
        'data' => $stats
    ]);
}

}
