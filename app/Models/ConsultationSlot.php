<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ConsultationSlot extends Model
{

use HasFactory;
    protected $fillable = [
        'lawyer_id',
        'start_time',
        'end_time',
        'is_booked',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_booked' => 'boolean',
    ];

    // Relationships
    public function lawyer()
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }

    public function appointment()
    {
        return $this->hasOne(Appointment::class);
    }
}
