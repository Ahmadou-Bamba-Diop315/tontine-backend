<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Membre;
use App\Models\Utilisateur;
use App\Models\Tontine;
use Carbon\Carbon;

class MembreSeeder extends Seeder
{
    public function run()
    {
        $tontine = Tontine::first();
        $utilisateurs = Utilisateur::all();

        $position = 1;

        foreach ($utilisateurs as $utilisateur) {
            Membre::create([
                'id_utilisateur' => $utilisateur->id,
                'id_tontine' => $tontine->id,
                'date_adhesion' => Carbon::now(),
                'position' => $position
            ]);

            $position++;
        }
    }
}

