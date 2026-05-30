<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $fillable = [
        'intervention_id',
        'client_id',
        'technicien_id',
        'note',
        'commentaire',
        'token',
        'token_expires_at',
        'complete',
    ];

    protected $casts = [
        'token_expires_at' => 'datetime',
        'complete'         => 'boolean',
    ];

    public function intervention()
    {
        return $this->belongsTo(Intervention::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function technicien()
    {
        return $this->belongsTo(User::class, 'technicien_id');
    }

    public function isExpired(): bool
    {
        return $this->token_expires_at && now()->isAfter($this->token_expires_at);
    }
}
