<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceZone extends Model
{
    use HasFactory;
    protected $table = 'price_zones';
    protected $fillable = ['zip_code', 'city', 'state', 'county', 'city_alias', 'pricing_zone', 'routine', 'priority', 'urgent', 'on_demand', 'affiliate_name'];
}
