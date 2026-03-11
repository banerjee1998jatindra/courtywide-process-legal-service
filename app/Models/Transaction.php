<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $fillable = ['user_id',
                           'order_id',
                           'invoice_id',
                           'order_number', 
                           'amount',
                           'paid', 
                           'status'];
}
