<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tour;
use App\Models\Tontine;
use App\Models\Membre;
use Carbon\Carbon;

class TourSeeder extends Seeder
{
    public function run()
    {
        $tontine = Tontine::first();

        $membres = Membre::where('id_tontine', $tontine->id)
            ->orderBy('position')
            ->get();

        $dateDebut = Carbon::now();

        foreach ($membres as $membre) {

            $dateFin = (clone $dateDebut)->addMonth();

            Tour::create([
                'id_tontine' => $tontine->id,
                'numero_tour' => $membre->position,
                'id_beneficiaire' => $membre->id_utilisateur,
                'montant' => $tontine->montant,
                'statut' => 'prevu',
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
            ]);

            $dateDebut = $dateFin;
        }
    }
}

