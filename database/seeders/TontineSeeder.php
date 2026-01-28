<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tontine;
use App\Models\Utilisateur;
use Carbon\Carbon;
class TontineSeeder extends Seeder
{
    public function run()
    {
        $tresorier = Utilisateur::where('role', 'tresorier')->first();

        Tontine::create([
            'nom_tontine' => 'Tontine Famille',
            'montant' => 10000,
            'frequence' => 'mensuel',
            'date_paiement' => Carbon::now(),
            'duree' => 6,
            'id_tresorier' => $tresorier->id
        ]);

        Tontine::create([
            'nom_tontine' => 'Tontine Amis',
            'montant' => 5000,
            'frequence' => 'hebdomadaire',
            'date_paiement' => Carbon::now(),
            'duree' => 10,
            'id_tresorier' => $tresorier->id
        ]);
    }
}

