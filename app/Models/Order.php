<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name',
        'shoe_id',
        'quantity',
        'order_date',
        'total_cost',
        'order_status',

    ];

    public function shoe()
{
    return $this->belongsTo(Shoe::class);
}
}

