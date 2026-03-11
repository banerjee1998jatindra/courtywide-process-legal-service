<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServeCoverageArea extends Model
{
    use HasFactory;

    protected $fillable = ['server_id',
                           'job_type_id',
                           'zip_id', 
                           'routine_fees',
                           'priority_fees', 
                           'urgent_fees',
                           'on_demand_fees', 
                           'status',
                           'internal_reference_number',
                           'status'];
}
