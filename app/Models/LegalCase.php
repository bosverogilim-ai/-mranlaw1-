<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LegalCase extends Model
{
    use HasFactory;

    public const STATUSES = ['pending', 'open', 'won', 'lost', 'settled', 'closed'];

    protected $fillable = [
        'case_number',
        'title',
        'description',
        'lawyer_id',
        'client_id',
        'status',
    ];

    public function lawyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'lawyer_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CaseDocument::class)->latest();
    }

    public function notes(): HasMany
    {
        return $this->hasMany(CaseNote::class)->latest();
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! filled($term)) {
            return $query;
        }

        return $query->where(function ($inner) use ($term) {
            $inner->where('title', 'like', "%{$term}%")
                ->orWhere('case_number', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }
}
