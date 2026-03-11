<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderSettings extends Model
{
    use HasFactory;
    
    protected $table = "order_settings";
    protected $fillable = [
         'order_id',
         'servee_id',
         'key',
         'value'
    ];
}