<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Tour extends Model
{
    protected $table = 'tours';

    protected $fillable = [
        'id_tontine',
        'numero_tour',
        'id_beneficiaire',
        'montant',
        'statut',
        'date_debut',
        'date_fin'
    ];
    public function tontine()
{
    return $this->belongsTo(Tontine::class, 'id_tontine');
}
public function beneficiaire()
{
    return $this->belongsTo(Utilisateur::class, 'id_beneficiaire');
}

}

