<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PieceStock extends Model
{
    protected $table = 'pieces_stock';

    protected $fillable = [
        'reference',
        'designation',
        'categorie',
        'quantite_stock',
        'seuil_alerte',
        'prix_unitaire',
        'fournisseur',
        'description',
    ];

    public function isEnAlerte(): bool
    {
        return $this->quantite_stock <= $this->seuil_alerte;
    }

    public function scopeEnAlerte($query)
    {
        return $query->whereColumn('quantite_stock', '<=', 'seuil_alerte');
    }
}
