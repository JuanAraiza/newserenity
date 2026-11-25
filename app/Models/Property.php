<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'legacy_id',
        'location_id',
        'name',
        'slug',
        'short_description',
        'description',
        'bedrooms',
        'bathrooms',
        'half_bathrooms',
        'guests',
        'price_daily',
        'price_weekly',
        'youtube_url',
        'map_lat',
        'map_lng',
        'show_map',
        'show_availability',
        'is_featured',
        'is_published',
        'is_long_term',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'bedrooms' => 'integer',
            'bathrooms' => 'decimal:1',
            'half_bathrooms' => 'integer',
            'guests' => 'integer',
            'price_daily' => 'decimal:2',
            'price_weekly' => 'decimal:2',
            'map_lat' => 'decimal:7',
            'map_lng' => 'decimal:7',
            'show_map' => 'boolean',
            'show_availability' => 'boolean',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'is_long_term' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $property): void {
            if (blank($property->slug) && filled($property->name)) {
                $property->slug = Str::slug($property->name);
            }
        });
    }

    public function location(): BelongsTo
    {
        return $this->belongsTo(Location::class);
    }

    public function amenities(): BelongsToMany
    {
        return $this->belongsToMany(Amenity::class)->withTimestamps();
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function rates(): HasMany
    {
        return $this->hasMany(PropertyRate::class)->orderBy('sort_order');
    }

    public function availabilities(): HasMany
    {
        return $this->hasMany(PropertyAvailability::class)->orderBy('start_date');
    }

    public function rateRestrictions(): BelongsToMany
    {
        return $this->belongsToMany(RateRestriction::class, 'property_rate_restriction')->withTimestamps();
    }

    public function maintenancePlans(): HasMany
    {
        return $this->hasMany(PropertyMaintenancePlan::class)->orderBy('next_due_date');
    }

    public function maintenanceLogs(): HasMany
    {
        return $this->hasMany(PropertyMaintenanceLog::class)->orderByDesc('maintenance_date');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
}
