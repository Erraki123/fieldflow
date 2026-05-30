<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $fillable = [
        'nom', 'prenom', 'cin', 'email', 'telephone',
        'adresse', 'ville', 'pays', 'notes'
    ];

    protected $attributes = [
        'pays' => 'Maroc',
    ];

    public function interventions()
    {
        return $this->hasMany(Intervention::class);
    }

    public function getNomCompletAttribute()
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
}
