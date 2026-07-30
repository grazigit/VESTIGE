<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Ordonnance extends Model
{
    use HasFactory;

    protected $fillable = [
        'consultation_id',
        'numero_ordonnance',
        'date_ordonnance',
        'date_validite',
        'instructions_generales',
        'statut',
    ];

    protected $casts = [
        'date_ordonnance' => 'date',
        'date_validite' => 'date',
    ];

    // Relations
    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function medicaments(): BelongsToMany
    {
        return $this->belongsToMany(Medicament::class, 'ordonnance_medicament')
                    ->withPivot('quantite', 'posologie', 'duree_traitement', 'instructions', 'delivre')
                    ->withTimestamps();
    }

    // Helper methods
    public function isExpired(): bool
    {
        return $this->date_validite && $this->date_validite->isPast();
    }

    public function generateNumero(): string
    {
        return 'ORD-' . date('Y') . '-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }
}
