<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'numero_patient',
        'antecedents_medicaux',
        'allergies',
        'groupe_sanguin',
        'contact_urgence_nom',
        'contact_urgence_phone',
        'poids',
        'taille',
    ];

    protected $casts = [
        'poids' => 'decimal:2',
        'taille' => 'decimal:2',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pathologies(): BelongsToMany
    {
        return $this->belongsToMany(Pathologie::class, 'patient_pathologie')
                    ->withPivot('date_diagnostic', 'statut', 'notes')
                    ->withTimestamps();
    }

    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class);
    }

    public function parametresVitaux(): HasMany
    {
        return $this->hasMany(ParametreVital::class);
    }

    // Helper methods
    public function getFullNameAttribute(): string
    {
        return $this->user->name;
    }

    public function getAgeAttribute(): ?int
    {
        return $this->user->date_naissance ? 
               $this->user->date_naissance->diffInYears(now()) : null;
    }

    public function getIMCAttribute(): ?float
    {
        if ($this->poids && $this->taille) {
            $tailleM = $this->taille / 100;
            return round($this->poids / ($tailleM * $tailleM), 2);
        }
        return null;
    }
}
