<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'payment_id';
    protected $fillable = [
        'reservation_id',
        'xendit_reference',
        'xendit_session_id',
        'amount',
        'status',
        'paid_at',
    ];
}