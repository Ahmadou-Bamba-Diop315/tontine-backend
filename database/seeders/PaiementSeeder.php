<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paiement;
use App\Models\Membre;
use Carbon\Carbon;

class PaiementSeeder extends Seeder
{
    public function run()
    {
        $membres = Membre::all();

        foreach ($membres as $index => $membre) {
            Paiement::create([
                'id_utilisateur' => $membre->id_utilisateur,
                'id_tontine' => $membre->id_tontine,
                'montant' => 10000,
                'date_paiement' => Carbon::now(),
                'statut' => $index % 2 === 0 ? 'paye' : 'en_retard',
            ]);
        }
    }
}

