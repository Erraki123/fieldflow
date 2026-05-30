<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nom', 'description', 'icone', 'couleur', 'actif'];

    public function techniciens()
    {
        return $this->belongsToMany(User::class);
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class);
    }
}
