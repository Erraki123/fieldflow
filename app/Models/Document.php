<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'intervention_id', 'chemin_pdf', 'envoye_par_email', 'date_generation'
    ];

    protected $casts = [
        'envoye_par_email' => 'boolean',
        'date_generation' => 'datetime',
    ];

    public function intervention()
    {
        return $this->belongsTo(Intervention::class);
    }
}
