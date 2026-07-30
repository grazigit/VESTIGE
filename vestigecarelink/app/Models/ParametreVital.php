<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParametreVital extends Model
{
    use HasFactory;

    protected $table = 'parametres_vitaux';

    protected $fillable = [
        'patient_id',
        'type_parametre',
        'valeur',
        'unite',
        'date_mesure',
        'notes',
        'alerte_declenchee',
    ];

    protected $casts = [
        'valeur' => 'decimal:2',
        'date_mesure' => 'datetime',
        'alerte_declenchee' => 'boolean',
    ];

    // Relations
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    // Helper methods
    public function getTypeParametreLabelAttribute(): string
    {
        return match($this->type_parametre) {
            'tension' => 'Tension artérielle',
            'glycemie' => 'Glycémie',
            'temperature' => 'Température',
            'poids' => 'Poids',
            'frequence_cardiaque' => 'Fréquence cardiaque',
            default => $this->type_parametre
        };
    }

    public function isAnormal(): bool
    {
        // Définir les seuils normaux selon le type
        return match($this->type_parametre) {
            'tension' => $this->valeur > 140 || $this->valeur < 90,
            'glycemie' => $this->valeur > 1.26 || $this->valeur < 0.7,
            'temperature' => $this->valeur > 38.5 || $this->valeur < 36,
            'frequence_cardiaque' => $this->valeur > 100 || $this->valeur < 60,
            default => false
        };
    }
}
