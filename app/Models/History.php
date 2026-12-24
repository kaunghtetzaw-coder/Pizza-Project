<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'payslip_image',
        'payment_method',
        'order_code',
        'total_amount',
    ];
}
