<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    public function run()
    {
        Utilisateur::create([
            'nom_utilisateur' => 'Tresorier Principal',
            'telephone' => '770000001',
            'email' => 'tresorier@test.com',
            'mot_de_passe' => Hash::make('password'),
            'role' => 'tresorier'
        ]);

        Utilisateur::create([
            'nom_utilisateur' => 'Membre Un',
            'telephone' => '770000002',
            'email' => 'membre1@test.com',
            'mot_de_passe' => Hash::make('password'),
            'role' => 'membre'
        ]);

        Utilisateur::create([
            'nom_utilisateur' => 'Membre Deux',
            'telephone' => '770000003',
            'email' => 'membre2@test.com',
            'mot_de_passe' => Hash::make('password'),
            'role' => 'membre'
        ]);
    }
}

