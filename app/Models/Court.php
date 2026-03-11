<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Court extends Model
{
    use HasFactory;
    protected $table = 'courts';
    protected $fillable = ['custom', 'court_name', 'jurisdiction','address','city_name','state','zip_code','county_name','court_level','court_type','affiliate','status'];
}
