<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Reservation extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_CHECKED_OUT = 'checked_out';
    public const STATUS_DECLINED = 'declined';
    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING => 'Pending',
        self::STATUS_APPROVED => 'Approved',
        self::STATUS_CHECKED_IN => 'Checked in',
        self::STATUS_CHECKED_OUT => 'Checked out',
        self::STATUS_DECLINED => 'Declined',
        self::STATUS_CANCELLED => 'Cancelled',
    ];

    /** Statuses that hold the accommodation, so no other stay may overlap them. */
    public const BLOCKING_STATUSES = [self::STATUS_APPROVED, self::STATUS_CHECKED_IN];

    /** Statuses that still matter for the future (an accommodation with these can't be deleted). */
    public const ACTIVE_STATUSES = [self::STATUS_PENDING, self::STATUS_APPROVED, self::STATUS_CHECKED_IN];

    public const DECLINE_REASONS = [
        'Dates no longer available',
        'Accommodation under maintenance',
        'Over the accommodation’s capacity',
        'Payment not received',
        'Other',
    ];

    public const SOURCE_ONLINE = 'online';
    public const SOURCE_WALK_IN = 'walk_in';

    protected $table = 'reservations';
    protected $primaryKey = 'reservation_id';

    protected $fillable = [
        'user_id',
        'accommodation_id',
        'check_in_date',
        'check_out_date',
        'total_price',
        'status',
        'source',
        'decline_reason',
        'staff_note',
        'approved_at',
        'declined_at',
        'checked_in_at',
        'checked_out_at',
        'cancelled_at',
        'package_id',
        'rooms',
        'adults',
        'children',
        'first_name',
        'last_name',
        'email',
        'mobile_number',
        'special_requests',
        'payment_method',
        'villa_total',
        'package_price',
    ];

    protected $casts = [
        'check_in_date' => 'datetime',
        'check_out_date' => 'datetime',
        'total_price' => 'decimal:2',
        'approved_at' => 'datetime',
        'declined_at' => 'datetime',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /* ---------- Relationships ---------- */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function accommodation(): BelongsTo
    {
        return $this->belongsTo(Accommodation::class, 'accommodation_id', 'accommodation_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class, 'package_id', 'package_id');
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(ReservationExperience::class, 'reservation_id', 'reservation_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'reservation_id', 'reservation_id');
    }

    /* ---------- Scopes ---------- */

    public function scopeStatus(Builder $query, string ...$statuses): void
    {
        $query->whereIn('status', $statuses);
    }

    public function scopeBlocking(Builder $query): void
    {
        $query->whereIn('status', self::BLOCKING_STATUSES);
    }

    /** Stays that share at least one night with [$checkIn, $checkOut). */
    public function scopeOverlapping(Builder $query, $checkIn, $checkOut): void
    {
        $query->where('check_in_date', '<', Carbon::parse($checkOut)->startOfDay())
            ->where('check_out_date', '>', Carbon::parse($checkIn)->startOfDay());
    }

    /* ---------- Workflow ---------- */

    /**
     * The approved or checked-in stay this one would double-book, if any.
     */
    public function conflictingReservation(): ?self
    {
        return self::query()
            ->where('accommodation_id', $this->accommodation_id)
            ->whereKeyNot($this->getKey())
            ->blocking()
            ->overlapping($this->check_in_date, $this->check_out_date)
            ->orderBy('check_in_date')
            ->first();
    }

    /** Guests may cancel online while the stay is pending or approved and hasn't started. */
    public function canBeCancelledByGuest(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_APPROVED], true)
            && $this->check_in_date->isAfter(today());
    }

    /** Still ahead of the guest: active and not yet checked out. */
    public function isUpcoming(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true)
            && $this->check_out_date->isAfter(today());
    }

    /** True kapag may Payment na may status na "paid". */
    public function isPaid(): bool
    {
        return $this->payments()->where('status', 'paid')->exists();
    }

    /* ---------- Display helpers ---------- */

    public function getCodeAttribute(): string
    {
        return 'RES-'.str_pad((string) $this->getKey(), 4, '0', STR_PAD_LEFT);
    }

    /** The guest-facing number shown on the customer site and in emails: "CDL-000001". */
    public function getReferenceAttribute(): string
    {
        return 'CDL-'.str_pad((string) $this->getKey(), 6, '0', STR_PAD_LEFT);
    }

    public function getGuestNameAttribute(): string
    {
        $name = trim($this->first_name.' '.$this->last_name);

        return $name !== '' ? $name : ($this->user?->name ?? 'Guest');
    }

    public function getGuestEmailAttribute(): ?string
    {
        return $this->email ?: $this->user?->email;
    }

    public function getNightsAttribute(): int
    {
        return (int) $this->check_in_date->copy()->startOfDay()->diffInDays($this->check_out_date->copy()->startOfDay());
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /** "Dec 20 – 22" or "Dec 30 – Jan 2", plus the year when asked. */
    public function dateRange(bool $withYear = false): string
    {
        $in = $this->check_in_date;
        $out = $this->check_out_date;
        $end = $in->isSameMonth($out) ? $out->format('j') : $out->format('M j');

        return $in->format('M j').' – '.$end.($withYear ? ', '.$out->format('Y') : '');
    }

    /**
     * The timeline shown in the reservation drawer.
     *
     * @return array<int, array{text: string, when: string}>
     */
    public function history(): array
    {
        $events = [[
            'text' => $this->source === self::SOURCE_WALK_IN ? 'Walk-in booked at the front desk' : 'Booked by guest online',
            'at' => $this->created_at,
        ]];

        if ($this->approved_at) {
            $events[] = ['text' => 'Approved'.($this->staff_note ? ' · note: “'.$this->staff_note.'”' : ''), 'at' => $this->approved_at];
        }
        if ($this->declined_at) {
            $events[] = ['text' => 'Declined · '.$this->decline_reason, 'at' => $this->declined_at];
        }
        if ($this->checked_in_at) {
            $events[] = ['text' => 'Guest checked in', 'at' => $this->checked_in_at];
        }
        if ($this->cancelled_at) {
            $events[] = ['text' => 'Cancelled by guest', 'at' => $this->cancelled_at];
        }
        if ($this->checked_out_at) {
            $events[] = ['text' => 'Guest checked out', 'at' => $this->checked_out_at];
        }

        return collect($events)
            ->filter(fn ($event) => $event['at'])
            ->sortBy('at')
            ->map(fn ($event) => ['text' => $event['text'], 'when' => $event['at']->format('M j, g:i A')])
            ->values()
            ->all();
    }
}