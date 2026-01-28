<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Tontine;
use App\Models\Paiement;
use App\Models\Tour;
class Utilisateur extends Model
{
    use HasApiTokens;
    protected $table = 'utilisateurs';

    protected $fillable = [
        'nom_utilisateur',
        'telephone',
        'email',
        'mot_de_passe',
        'role'
    ];

    protected $hidden = [
        'mot_de_passe'
    ];
    public function tontinesCreees()
{
    return $this->hasMany(Tontine::class, 'id_tresorier');
}
 public function tontines()
{
    return $this->belongsToMany(
        Tontine::class,
        'tontine_utilisateur',
        'id_utilisateur',
        'id_tontine'
    );
}

public function membres()
{
    return $this->hasMany(Membre::class, 'id_utilisateur');
}

public function paiements()
{
    return $this->hasMany(Paiement::class, 'id_utilisateur');
}

public function toursRecus()
{
    return $this->hasMany(Tour::class, 'id_beneficiaire');
}

}

