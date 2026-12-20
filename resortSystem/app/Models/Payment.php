<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Xendit payment attempt. unpaid -> paid / failed (set by the webhook).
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