<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'role' => 'integer',
        'email_verified_at' => 'datetime',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 1;
    }

    public function isLawyer(): bool
    {
        return $this->role === 2;
    }

    public function isClient(): bool
    {
        return $this->role === 3;
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            1 => 'Administrator',
            2 => 'Attorney',
            default => 'Client',
        };
    }

    public function lawyerProfile()
    {
        return $this->hasOne(LawyerProfile::class);
    }

    public function clientProfile()
    {
        return $this->hasOne(ClientProfile::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class, 'client_id');
    }

    public function consultationSlots()
    {
        return $this->hasMany(ConsultationSlot::class, 'lawyer_id');
    }

    public function legalCasesAsLawyer()
    {
        return $this->hasMany(LegalCase::class, 'lawyer_id');
    }

    public function legalCasesAsClient()
    {
        return $this->hasMany(LegalCase::class, 'client_id');
    }
}
