<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderFee extends Model
{
    use HasFactory;
    
    protected $table = "order_fees";
    protected $fillable = [
         'order_id',
         'job_id',
         'amount',
         'name',
         'quantity',
         'type'
    ];

    public function service_info()
    {
        return $this->belongsTo(ServiceType::class, 'name', 'id');
    }

    public function jobStatus()
    {
        return $this->belongsTo(OrderJobsStatus::class, 'job_id', 'job_id');
    }

    const TYPE_SERVICE = 'service';
    const TYPE_STATUTORY = 'statutory';
    const TYPE_VENDOR = 'vendor';

    const FOR_WITNESS_FEE = 'Witness Fees';
    const FOR_PUBLIC_ENTITY = 'Public Entity';
    const FOR_VOID = 'Void';
    const FOR_MISCELLANEOUS_FEE = 'Misc Fees';
}