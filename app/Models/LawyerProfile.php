<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LawyerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bar_number',
        'specialty',
        'bio',
        'hourly_rate',
        'is_active',
    ];

    protected $casts = [
        'hourly_rate' => 'integer',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function formattedRate(): string
    {
        return '$'.number_format($this->hourly_rate / 100).' / hr';
    }

    public function hourlyRateInDollars(): int
    {
        return (int) round($this->hourly_rate / 100);
    }
}
