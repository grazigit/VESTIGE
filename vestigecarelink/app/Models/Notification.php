<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'titre',
        'message',
        'canal',
        'statut',
        'date_envoi',
        'lu',
    ];

    protected $casts = [
        'date_envoi' => 'datetime',
        'lu' => 'boolean',
    ];

    // Relations
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeNonLu($query)
    {
        return $query->where('lu', false);
    }

    public function scopeEnvoye($query)
    {
        return $query->where('statut', 'envoye');
    }

    // Helper methods
    public function marquerCommeLu(): void
    {
        $this->update(['lu' => true]);
    }

    public function getCanalLabelAttribute(): string
    {
        return match($this->canal) {
            'email' => 'Email',
            'sms' => 'SMS',
            'whatsapp' => 'WhatsApp',
            'app' => 'Application',
            default => $this->canal
        };
    }
}
