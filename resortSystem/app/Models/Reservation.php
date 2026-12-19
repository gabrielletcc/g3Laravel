<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];
}