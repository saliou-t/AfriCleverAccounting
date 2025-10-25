<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Devis extends Model
{
    protected $fillable = [
        'user_id',
        'numero_devis',
        'client_nom',
        'client_email',
        'client_telephone',
        'client_adresse',
        'montant_ht',
        'taux_tva',
        'montant_ttc',
        'devise',
        'date_devis',
        'date_validite',
        'statut',
        'notes',
        'articles'
    ];

    protected $casts = [
        'montant_ht' => 'decimal:2',
        'taux_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
        'date_devis' => 'date',
        'date_validite' => 'date',
        'articles' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
