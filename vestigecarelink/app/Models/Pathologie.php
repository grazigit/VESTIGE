<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Pathologie extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'description',
        'categorie',
        'symptomes',
    ];

    protected $casts = [
        'symptomes' => 'array',
    ];

    // Relations
    public function patients(): BelongsToMany
    {
        return $this->belongsToMany(Patient::class, 'patient_pathologie')
                    ->withPivot('date_diagnostic', 'statut', 'notes')
                    ->withTimestamps();
    }
}
