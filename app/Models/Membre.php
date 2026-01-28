<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Utilisateur;
use App\Models\Tontine;


class Membre extends Model
{
    protected $table = 'membres';

    protected $fillable = [
        'id_utilisateur',
        'id_tontine',
        'date_adhesion',
        'position'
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

