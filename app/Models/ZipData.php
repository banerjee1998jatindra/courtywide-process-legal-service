<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZipData extends Model
{
    use HasFactory;
    protected $table = 'zip_datas';
    protected $fillable = ['zipcode', 'city', 'county', 'ca', 'notices', 'complaints', 'notice', 'notice_rush', 'complaint', 'complaint_rush','notice_email','complaint_email'];
}
