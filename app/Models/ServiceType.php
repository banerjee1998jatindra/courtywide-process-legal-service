<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceType extends Model
{
    use HasFactory;

    protected $table = 'service_types';

    const STATUS_ACTIVE = 'Active';
    const STATUS_INACTIVE = 'Inactive';

    const SERVICE_OF_PROCESS_ROUTINE = 'Service of Process, Routine';
    const SERVICE_OF_PROCESS_PRIORITY = 'Service of Process, Priority';
    const SERVICE_OF_PROCESS_URGENT = 'Service of Process, Urgent';
    const SERVICE_OF_PROCESS_ON_DEMAND = 'Service of Process, On-Demand';
}
