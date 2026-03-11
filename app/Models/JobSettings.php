<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobSettings extends Model
{
    use HasFactory;
    protected $table = 'job_settings';
    protected $fillable = ['key', 'value', 'order_id', 'job_number'];
}
