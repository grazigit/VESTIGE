<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'rendez_vous_id',
        'montant',
        'methode_paiement',
        'statut',
        'reference_transaction',
        'description',
        'date_paiement',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_paiement' => 'datetime',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rendezVous(): BelongsTo
    {
        return $this->belongsTo(RendezVous::class);
    }

    // Scopes
    public function scopeReussi($query)
    {
        return $query->where('statut', 'reussi');
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    // Helper methods
    public function getMethodePaiementLabelAttribute(): string
    {
        return match($this->methode_paiement) {
            'especes' => 'Espèces',
            'orange_money' => 'Orange Money',
            'mobile_money' => 'Mobile Money',
            default => $this->methode_paiement
        };
    }

    public function getStatutLabelAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'reussi' => 'Réussi',
            'echec' => 'Échec',
            'rembourse' => 'Remboursé',
            default => $this->statut
        };
    }
}
