<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProjet extends Model
{
    use HasFactory;

    protected $fillable = [
        'utilisateur_id',
        'projet_id',
        'statut',

        'etat',
    ];

    /**
     * 🔗 Relation avec l' utilisateur
     */
    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }


    /**
     * 🔗 Relation avec le projet
     */
    public function projet()
    {
        return $this->belongsTo(Projet::class, 'projet_id');
    }

    
}
