<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer',
        'shoe_id',
        'quantity',
        'date',
        'total_cost',
        'status',

    ];
}
