<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    use HasFactory;

    protected $fillable = [
        'cinema_id',
        'name',
        'seat_total',
        'seat_rows',
        'seat_columns',
    ];

    protected function casts(): array
    {
        return [
            'seat_total' => 'integer',
            'seat_rows' => 'integer',
            'seat_columns' => 'integer',
        ];
    }

    public function cinema(): BelongsTo
    {
        return $this->belongsTo(Cinema::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function seatMap(): array
    {
        $seats = [];
        $maxSeats = $this->seat_total;
        $current = 0;

        for ($row = 0; $row < $this->seat_rows; $row++) {
            $rowLabel = chr(65 + $row);
            $line = [];

            for ($col = 1; $col <= $this->seat_columns; $col++) {
                if ($current >= $maxSeats) {
                    break;
                }

                $line[] = $rowLabel.$col;
                $current++;
            }

            if ($line !== []) {
                $seats[] = $line;
            }
        }

        return $seats;
    }
}
