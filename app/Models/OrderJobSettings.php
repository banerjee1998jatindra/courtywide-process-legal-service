<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderJobSettings extends Model
{
    use HasFactory;
    protected $table = 'order_job_settings';
    protected $fillable = [
        'order_job_status_id',
        'keys',
        'value',
    ];
}
