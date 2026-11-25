<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class Inquiry extends Model
{
    use HasFactory;

    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_CLOSED = 'closed';

    protected static function booted(): void
    {
        static::saving(function (self $inquiry): void {
            if (! $inquiry->isDirty('status')) {
                return;
            }

            $now = now();

            if (Auth::check()) {
                $inquiry->status_updated_by = Auth::id();
            }

            if ($inquiry->status === self::STATUS_NEW) {
                $inquiry->contacted_at = null;
                $inquiry->closed_at = null;
                $inquiry->closed_reason = null;

                return;
            }

            if ($inquiry->status === self::STATUS_CONTACTED) {
                if (! $inquiry->contacted_at) {
                    $inquiry->contacted_at = $now;
                }

                $inquiry->closed_at = null;
                $inquiry->closed_reason = null;

                return;
            }

            if ($inquiry->status === self::STATUS_CLOSED) {
                if (! $inquiry->contacted_at) {
                    $inquiry->contacted_at = $now;
                }

                if (! $inquiry->closed_at) {
                    $inquiry->closed_at = $now;
                }
            }
        });

        static::saved(function (self $inquiry): void {
            if (! $inquiry->wasChanged('status')) {
                return;
            }

            $previousStatus = $inquiry->getPrevious()['status'] ?? null;

            $inquiry->statusChanges()->create([
                'from_status' => $previousStatus,
                'to_status' => $inquiry->status,
                'closed_reason' => $inquiry->status === self::STATUS_CLOSED ? $inquiry->closed_reason : null,
                'changed_by' => $inquiry->status_updated_by,
                'changed_at' => now(),
            ]);
        });
    }

    protected $fillable = [
        'property_id',
        'name',
        'email',
        'phone',
        'travel_start_date',
        'travel_end_date',
        'travel_guests',
        'status',
        'contacted_at',
        'closed_at',
        'closed_reason',
        'status_updated_by',
        'message',
        'source',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'travel_start_date' => 'date',
            'travel_end_date' => 'date',
            'travel_guests' => 'integer',
            'status' => 'string',
            'contacted_at' => 'datetime',
            'closed_at' => 'datetime',
            'status_updated_by' => 'integer',
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_NEW => 'Nuevo',
            self::STATUS_CONTACTED => 'Contactado',
            self::STATUS_CLOSED => 'Cerrado',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function statusUpdatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'status_updated_by');
    }

    public function statusChanges(): HasMany
    {
        return $this->hasMany(InquiryStatusChange::class)->orderByDesc('changed_at');
    }
}
