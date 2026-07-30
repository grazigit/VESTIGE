<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'date_naissance',
        'sexe',
        'adresse',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'date_naissance' => 'date',
    ];

    // Relations
    public function patient(): HasOne
    {
        return $this->hasOne(Patient::class);
    }

    public function rendezVousPatient(): HasMany
    {
        return $this->hasMany(RendezVous::class, 'patient_id');
    }

    public function rendezVousMedecin(): HasMany
    {
        return $this->hasMany(RendezVous::class, 'medecin_id');
    }

    public function consultationsPatient(): HasMany
    {
        return $this->hasMany(Consultation::class, 'patient_id');
    }

    public function consultationsMedecin(): HasMany
    {
        return $this->hasMany(Consultation::class, 'medecin_id');
    }

    public function paiements(): HasMany
    {
        return $this->hasMany(Paiement::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    // Helper methods
    public function isPatient(): bool
    {
        return $this->role === 'patient';
    }

    public function isMedecin(): bool
    {
        return $this->role === 'medecin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
