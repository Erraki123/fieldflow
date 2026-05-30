<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Technicien extends Model
{
    protected $fillable = [
        'user_id', 'cin', 'nom', 'prenom', 'telephone',
        'email', 'adresse', 'ville', 'pays',
        'date_naissance', 'date_embauche', 'photo', 'notes', 'actif'
    ];

    protected $attributes = [
        'pays' => 'Maroc',
        'actif' => true,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getNomCompletAttribute()
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
}
