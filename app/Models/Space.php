<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Space extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'type',
        'capacity',
        'description',
        'usage_rules',
        'availability',
        'location',
        'price_per_hour',
        'has_lighting',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'usage_rules' => 'array',
            'price_per_hour' => 'decimal:2',
            'has_lighting' => 'boolean',
            'is_available' => 'boolean',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
