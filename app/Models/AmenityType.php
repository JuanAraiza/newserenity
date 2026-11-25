<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AmenityType extends Model
{
    use HasFactory;

    protected $fillable = [
        'legacy_id',
        'name',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function amenities(): HasMany
    {
        return $this->hasMany(Amenity::class)->orderBy('sort_order');
    }
}
