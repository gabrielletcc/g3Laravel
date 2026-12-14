<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
