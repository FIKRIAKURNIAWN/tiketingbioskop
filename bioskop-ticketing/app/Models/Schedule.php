<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'movie_id',
        'studio_id',
        'show_date',
        'show_time',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'show_date' => 'date',
            'show_time' => 'datetime:H:i',
            'price' => 'decimal:2',
        ];
    }

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function studio(): BelongsTo
    {
        return $this->belongsTo(Studio::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function occupiedSeats(): array
    {
        return BookingSeat::query()
            ->whereHas('booking', function ($query): void {
                $query->where('schedule_id', $this->id)
                    ->where(function ($q): void {
                        $q->where('payment_status', 'paid')
                            ->orWhere(function ($p): void {
                                $p->whereIn('payment_status', ['unpaid', 'pending'])
                                    ->where('expires_at', '>', now());
                            });
                    });
            })
            ->pluck('seat_number')
            ->all();
    }

    public function showDateTime(): Carbon
    {
        return Carbon::parse($this->show_date->format('Y-m-d').' '.$this->show_time->format('H:i:s'));
    }
}
