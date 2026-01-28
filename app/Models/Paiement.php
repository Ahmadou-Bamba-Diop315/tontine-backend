<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    protected $table = 'paiements';

    protected $fillable = [
        'id_utilisateur',
        'id_tontine',
        'montant',
        'date_paiement',
        'statut'
    ];
    public function utilisateur()
{
    return $this->belongsTo(Utilisateur::class, 'id_utilisateur');
}
public function tontine()
{
    return $this->belongsTo(Tontine::class, 'id_tontine');
}

}

