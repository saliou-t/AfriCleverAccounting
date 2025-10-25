<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facture extends Model
{
    protected $fillable = [
        'user_id',
        'numero_facture',
        'client_nom',
        'client_email',
        'client_telephone',
        'client_adresse',
        'montant_ht',
        'taux_tva',
        'montant_ttc',
        'devise',
        'date_facture',
        'date_echeance',
        'statut',
        'notes',
        'articles'
    ];

    protected $casts = [
        'montant_ht' => 'decimal:2',
        'taux_tva' => 'decimal:2',
        'montant_ttc' => 'decimal:2',
        'date_facture' => 'date',
        'date_echeance' => 'date',
        'articles' => 'array'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }
}
