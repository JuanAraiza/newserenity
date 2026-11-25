<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class PropertyAvailability extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (self $availability): void {
            if (! $availability->property_id || ! $availability->start_date || ! $availability->end_date) {
                return;
            }

            $startDate = Carbon::parse($availability->start_date)->startOfDay();
            $endDate = Carbon::parse($availability->end_date)->startOfDay();

            if ($endDate->lt($startDate)) {
                throw ValidationException::withMessages([
                    'end_date' => 'La fecha de fin debe ser mayor o igual a la fecha de inicio.',
                ]);
            }

            $hasOverlap = self::query()
                ->where('property_id', $availability->property_id)
                ->when($availability->exists, fn ($query) => $query->whereKeyNot($availability->getKey()))
                ->whereDate('start_date', '<=', $endDate->toDateString())
                ->whereDate('end_date', '>=', $startDate->toDateString())
                ->exists();

            if ($hasOverlap) {
                throw ValidationException::withMessages([
                    'start_date' => 'El rango de fechas se traslapa con otra disponibilidad de esta propiedad.',
                ]);
            }
        });
    }

    protected $fillable = [
        'legacy_id',
        'property_id',
        'start_date',
        'end_date',
        'title',
        'type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
