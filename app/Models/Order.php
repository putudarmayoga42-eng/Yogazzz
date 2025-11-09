<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
    'user_id',
    'package_id',
    'payment_method',
    'status',
    'total_amount',
    'transaction_id',
    'notes'
];
    
}