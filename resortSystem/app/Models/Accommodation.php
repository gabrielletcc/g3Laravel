<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Accommodation extends Model
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_OCCUPIED = 'occupied';
    public const STATUS_MAINTENANCE = 'maintenance';

    public const STATUSES = [
        self::STATUS_AVAILABLE => 'Available',
        self::STATUS_OCCUPIED => 'Occupied',
        self::STATUS_MAINTENANCE => 'Maintenance',
    ];

    protected $table = 'accommodations';
    protected $primaryKey = 'accommodation_id';

    protected $fillable = [
        'accommodation_name',
        'description',
        'capacity',
        'price_per_night',
        'availability_status',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'price_per_night' => 'decimal:2',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'accommodation_id', 'accommodation_id');
    }

    /** Pending, approved or checked-in stays: while any exist, the accommodation can't be deleted. */
    public function activeReservations(): HasMany
    {
        return $this->reservations()->whereIn('status', Reservation::ACTIVE_STATUSES)->orderBy('check_in_date');
    }

    /**
     * Accommodations guests can book: everything except Maintenance.
     * "Occupied" only means someone is staying tonight; future dates are still open.
     */
    public function scopeBookable(Builder $query): void
    {
        $query->where('availability_status', '!=', self::STATUS_MAINTENANCE);
    }

    /** Accommodations with no approved or checked-in stay on these dates. */
    public function scopeFreeBetween(Builder $query, $checkIn, $checkOut): void
    {
        $query->bookable()->whereDoesntHave('reservations', function (Builder $reservations) use ($checkIn, $checkOut) {
            $reservations->blocking()->overlapping($checkIn, $checkOut);
        });
    }
}
