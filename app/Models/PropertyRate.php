<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'legacy_id',
        'property_id',
        'rate_season_id',
        'season_name',
        'daily_rate',
        'weekly_rate',
        'monthly_rate',
        'minimum_nights',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'daily_rate' => 'decimal:2',
            'weekly_rate' => 'decimal:2',
            'monthly_rate' => 'decimal:2',
            'minimum_nights' => 'integer',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function season(): BelongsTo
    {
        return $this->belongsTo(RateSeason::class, 'rate_season_id');
    }
}
