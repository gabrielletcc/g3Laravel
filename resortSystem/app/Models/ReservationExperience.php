<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Add-on on a reservation. Price is copied at booking time.
class ReservationExperience extends Model
{
    protected $table = 'reservation_experiences';
    protected $primaryKey = 'reservation_experience_id';

    protected $fillable = [
        'reservation_id',
        'amenity_id',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function amenity(): BelongsTo
    {
        return $this->belongsTo(Amenity::class, 'amenity_id', 'amenity_id');
    }
}
