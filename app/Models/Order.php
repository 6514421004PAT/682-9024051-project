<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    
    protected $table = 'bubbletea_orders'; 

    protected $fillable = [
        'order_number',
        'total_price',
        'payment_method',
        'status',
        'staff_name',
        'created_at',
        'order_type'
    ];

    public $timestamps = false;
}