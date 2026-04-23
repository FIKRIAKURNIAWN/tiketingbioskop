<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'genre',
        'duration',
        'age_rating',
        'synopsis',
        'poster',
        'trailer_url',
        'cast',
        'director',
        'status',
        'release_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'release_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function scopeNowShowing(Builder $query): void
    {
        $query->where('status', 'now_showing')->where('is_active', true);
    }

    public function scopeUpcoming(Builder $query): void
    {
        $query->where('status', 'upcoming')->where('is_active', true);
    }
}
