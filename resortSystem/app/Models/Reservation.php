<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

// Booking. pending -> approved -> checked_in -> checked_out (or declined / cancelled).
// Change status through ReservationWorkflow, not directly.
// code = RES-0001 (staff), reference = CDL-000001 (guests).
class Reservation extends Model
{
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

    // these block the villa for other bookings
    public const BLOCKING_STATUSES = [self::STATUS_APPROVED, self::STATUS_CHECKED_IN];

    // not finished yet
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

    // Stays sharing a night with these dates (same-day checkout/checkin is ok)
    public function scopeOverlapping(Builder $query, $checkIn, $checkOut): void
    {
        $query->where('check_in_date', '<', Carbon::parse($checkOut)->startOfDay())
            ->where('check_out_date', '>', Carbon::parse($checkIn)->startOfDay());
    }

    /* ---------- Workflow ---------- */

    // The booking this one would clash with, or null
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

    // pending/approved and before check-in day
    public function canBeCancelledByGuest(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_APPROVED], true)
            && $this->check_in_date->isAfter(today());
    }

    // for the Upcoming list on My reservations
    public function isUpcoming(): bool
    {
        return in_array($this->status, self::ACTIVE_STATUSES, true)
            && $this->check_out_date->isAfter(today());
    }

    // True when a payment for it has status "paid".
    // Lists load is_paid up front (withPaidFlag) so this doesn't query once per row.
    public function isPaid(): bool
    {
        if (array_key_exists('is_paid', $this->attributes)) {
            return (bool) $this->attributes['is_paid'];
        }

        return $this->payments()->where('status', 'paid')->exists();
    }

    // Adds is_paid to each row in one query, for isPaid()
    public function scopeWithPaidFlag(Builder $query): void
    {
        $query->withExists(['payments as is_paid' => fn (Builder $payments) => $payments->where('status', 'paid')]);
    }

    /* ---------- Display helpers ---------- */

    public function getCodeAttribute(): string
    {
        return 'RES-'.str_pad((string) $this->getKey(), 4, '0', STR_PAD_LEFT);
    }

    // guest-facing number, e.g. CDL-000001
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

    // "2 adults, 1 child · 1 room"
    public function getPartySummaryAttribute(): string
    {
        $parts = [trans_choice('{1} :count adult|[2,*] :count adults', (int) $this->adults)];
        if ((int) $this->children > 0) {
            $parts[] = trans_choice('{1} :count child|[2,*] :count children', (int) $this->children);
        }

        return implode(', ', $parts).' · '.trans_choice('{1} :count room|[2,*] :count rooms', (int) ($this->rooms ?: 1));
    }

    // "GCash", "Cash", or null when none was picked
    public function getPaymentLabelAttribute(): ?string
    {
        if (! $this->payment_method) {
            return null;
        }

        return \App\Http\Requests\Admin\WalkInReservationRequest::paymentMethods()[$this->payment_method]
            ?? ucfirst(str_replace('_', ' ', $this->payment_method));
    }

    public function getNightsAttribute(): int
    {
        return (int) $this->check_in_date->copy()->startOfDay()->diffInDays($this->check_out_date->copy()->startOfDay());
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    // "Dec 20 – 22", pass true to add the year
    public function dateRange(bool $withYear = false): string
    {
        $in = $this->check_in_date;
        $out = $this->check_out_date;
        $end = $in->isSameMonth($out) ? $out->format('j') : $out->format('M j');

        return $in->format('M j').' – '.$end.($withYear ? ', '.$out->format('Y') : '');
    }

    /**
     * Timeline for the admin reservation drawer.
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