<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Villa. Status: available, occupied (guest staying now) or maintenance (hidden).
class Accommodation extends Model
{
    protected $table = 'accommodations';
    protected $primaryKey = 'accommodation_id';
    protected $fillable = [
        'accommodation_name',
        'description',
        'capacity',
        'price_per_night',
        'availability_status',
        'category',
        'villa_type',
        'min_guests',
        'size_sqm',
        'bed_setup',
        'overview',
        'highlights',
    ];

    // fields the admin form edits, also sent to it as the row's data-item
    public const FORM_FIELDS = [
        'accommodation_id', 'accommodation_name', 'category', 'villa_type', 'description', 'overview',
        'capacity', 'min_guests', 'size_sqm', 'bed_setup', 'highlights', 'price_per_night', 'availability_status',
    ];

    protected $casts = [
        'capacity' => 'integer',
        'min_guests' => 'integer',
        'size_sqm' => 'integer',
        'price_per_night' => 'decimal:2',
    ];

    public const STATUS_AVAILABLE = 'available';
    public const STATUS_OCCUPIED = 'occupied';
    public const STATUS_MAINTENANCE = 'maintenance';

    public const STATUSES = [
        self::STATUS_AVAILABLE => 'Available',
        self::STATUS_OCCUPIED => 'Occupied',
        self::STATUS_MAINTENANCE => 'Maintenance',
    ];

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'accommodation_id', 'accommodation_id');
    }

    // Active stays, villa can't be deleted while there are any
    public function activeReservations(): HasMany
    {
        return $this->reservations()->whereIn('status', Reservation::ACTIVE_STATUSES)->orderBy('check_in_date');
    }

    // Everything except maintenance
    public function scopeBookable(Builder $query): void
    {
        $query->where('availability_status', '!=', self::STATUS_MAINTENANCE);
    }

    // Bookable and free on these dates
    public function scopeFreeBetween(Builder $query, $checkIn, $checkOut): void
    {
        $query->bookable()->whereDoesntHave('reservations', function (Builder $reservations) use ($checkIn, $checkOut) {
            $reservations->blocking()->overlapping($checkIn, $checkOut);
        });
    }
}
