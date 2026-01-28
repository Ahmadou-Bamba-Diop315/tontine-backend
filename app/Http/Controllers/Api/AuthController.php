<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'mot_de_passe' => 'required'
        ]);

        $utilisateur = Utilisateur::where('email', $request->email)->first();

        if (!$utilisateur || !Hash::check($request->mot_de_passe, $utilisateur->mot_de_passe)) {
            return response()->json([
                'message' => 'Identifiants incorrects'
            ], 401);
        }

        $token = $utilisateur->createToken('angular-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'utilisateur' => $utilisateur
        ]);
    }
    public function register(Request $request)
{
    $request->validate([
        'nom_utilisateur' => 'required|string|max:255',
        'email' => 'required|email|unique:utilisateurs,email',
        'telephone' => 'required|string',
        'mot_de_passe' => 'required|min:6',
        'role' => 'required|in:membre,tresorier'
    ]);

    $utilisateur = Utilisateur::create([
        'nom_utilisateur' => $request->nom_utilisateur,
        'email' => $request->email,
        'telephone' => $request->telephone,
        'role' => $request->role,
        'mot_de_passe' => Hash::make($request->mot_de_passe)
    ]);

    $token = $utilisateur->createToken('auth_token')->plainTextToken;

    return response()->json([
        'token' => $token,
        'utilisateur' => $utilisateur
    ], 201);
}
    public function logout(Request $request)
   {
         $request->user()->currentAccessToken()->delete();
     
         return response()->json([
             'message' => 'Déconnexion réussie'
         ]);
         }

}

