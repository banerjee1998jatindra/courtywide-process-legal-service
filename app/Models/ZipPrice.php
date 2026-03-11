<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZipPrice extends Model
{
    use HasFactory;

    protected $fillable = ['zip_code', 'city', 'state', 'county', 'city_alias_name', 'pricing_zone', 'routine', 'priority', 'ugent', 'on_demand', 'affiliate_name', 'email', 'address', 'phone'];

}
