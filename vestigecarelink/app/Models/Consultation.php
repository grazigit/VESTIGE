<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'medecin_id',
        'rendez_vous_id',
        'date_consultation',
        'motif_consultation',
        'symptomes',
        'examen_clinique',
        'diagnostic',
        'recommandations',
        'tension_systolique',
        'tension_diastolique',
        'temperature',
        'frequence_cardiaque',
        'poids',
    ];

    protected $casts = [
        'date_consultation' => 'datetime',
        'tension_systolique' => 'decimal:2',
        'tension_diastolique' => 'decimal:2',
        'temperature' => 'decimal:1',
        'poids' => 'decimal:2',
    ];

    // Relations
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function medecin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'medecin_id');
    }

    public function rendezVous(): BelongsTo
    {
        return $this->belongsTo(RendezVous::class);
    }

    public function ordonnances(): HasMany
    {
        return $this->hasMany(Ordonnance::class);
    }

    // Helper methods
    public function getTensionAttribute(): ?string
    {
        if ($this->tension_systolique && $this->tension_diastolique) {
            return $this->tension_systolique . '/' . $this->tension_diastolique;
        }
        return null;
    }
}
