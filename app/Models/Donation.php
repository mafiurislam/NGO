<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'transaction_id', 'razorpay_order_id', 'razorpay_payment_id', 'payment_screenshot', 'donor_name',
        'mobile', 'email', 'address', 'amount', 'payment_method', 'status', 'purpose', 'paid_at'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];
}
