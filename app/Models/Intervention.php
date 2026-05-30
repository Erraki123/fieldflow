<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    protected $fillable = [
        'numero', 'client_id', 'technicien_id', 'category_id', 'created_by',
        'type_intervention', 'description_probleme', 'instructions_admin', 'statut',
        'priorite', 'date_intervention', 'heure_souhaitee',
        'accepted_at', 'started_at', 'finished_at',
        'adresse_intervention', 'client_lat', 'client_lng',
        'notes_technicien', 'motif_rejet', 'montant_main_oeuvre'
    ];

    protected $casts = [
        'accepted_at'   => 'datetime',
        'started_at'    => 'datetime',
        'finished_at'   => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($m) {
            $m->numero = 'BT-' . date('Y') . '-' . str_pad(
                Intervention::count() + 1, 4, '0', STR_PAD_LEFT
            );
        });
    }

    public function client()      { return $this->belongsTo(Client::class); }
    public function technicien()  { return $this->belongsTo(User::class, 'technicien_id'); }
    public function category()    { return $this->belongsTo(Category::class); }
    public function createdBy()   { return $this->belongsTo(User::class, 'created_by'); }
    public function pieces()      { return $this->hasMany(PieceUtilisee::class); }
    public function signature()   { return $this->hasOne(Signature::class); }
    public function document()    { return $this->hasOne(Document::class); }
    public function evaluation()  { return $this->hasOne(Evaluation::class); }

    public function getTotalPiecesAttribute()
    {
        return $this->pieces->sum('total');
    }

    public function getTotalAttribute()
    {
        return $this->total_pieces + $this->montant_main_oeuvre;
    }
}

