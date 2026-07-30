<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Medicament extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'forme',
        'dosage',
        'description',
        'prix_unitaire',
        'stock_actuel',
        'stock_minimum',
        'disponible',
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'disponible' => 'boolean',
    ];

    // Relations
    public function ordonnances(): BelongsToMany
    {
        return $this->belongsToMany(Ordonnance::class, 'ordonnance_medicament')
                    ->withPivot('quantite', 'posologie', 'duree_traitement', 'instructions', 'delivre')
                    ->withTimestamps();
    }

    // Scopes
    public function scopeDisponible($query)
    {
        return $query->where('disponible', true)->where('stock_actuel', '>', 0);
    }

    public function scopeStockFaible($query)
    {
        return $query->whereColumn('stock_actuel', '<=', 'stock_minimum');
    }

    // Helper methods
    public function isStockFaible(): bool
    {
        return $this->stock_actuel <= $this->stock_minimum;
    }

    public function getStockStatutAttribute(): string
    {
        if ($this->stock_actuel <= 0) {
            return 'rupture';
        } elseif ($this->isStockFaible()) {
            return 'faible';
        }
        return 'normal';
    }
}
