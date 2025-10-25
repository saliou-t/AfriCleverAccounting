<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rapport extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'titre',
        'date_debut',
        'date_fin',
        'donnees',
        'format',
        'chemin_fichier'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'donnees' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
