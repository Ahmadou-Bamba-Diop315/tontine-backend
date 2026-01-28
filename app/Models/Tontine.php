<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Utilisateur;
use App\Models\Membre;
class Tontine extends Model
{
    protected $table = 'tontines';

    protected $fillable = [
        'nom_tontine',
        'montant',
        'frequence',
        'date_paiement',
        'duree',
        'id_tresorier'
    ];
    public function tresorier()
{
    return $this->belongsTo(Utilisateur::class, 'id_tresorier');
}
public function membres()
{

    return $this->hasMany(Membre::class, 'id_tontine');
}
public function paiements()
{
    return $this->hasMany(Paiement::class, 'id_tontine');
}
public function tours()
{
    return $this->hasMany(Tour::class, 'id_tontine');
}

}

