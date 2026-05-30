<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PieceUtilisee extends Model
{
    protected $table = 'pieces_utilisees';

    protected $fillable = [
        'intervention_id', 'designation', 'quantite',
        'prix_unitaire', 'total'
    ];

    public function intervention()
    {
        return $this->belongsTo(Intervention::class);
    }
}
