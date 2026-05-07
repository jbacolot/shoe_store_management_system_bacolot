<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'amount_paid',
        'remaining_balance',
        'payment_method',
        'payment_date',
        'payment_status',
    ];

    public function order()
{
    return $this->belongsTo(Order::class);
}
}
