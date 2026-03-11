<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OrderStatus extends Model
{
    use HasFactory;

    const STATUS_BY_TYPE_STAFF = 'staff';
    const STATUS_BY_TYPE_SERVER = 'server';
    const STATUS_BY_TYPE_VENDOR = 'vendor';

    const REQUEST_STATUS_EMAIL = 'email';
    const REQUEST_STATUS_MMS = 'mms';

    protected $table = 'order_status';
    protected $fillable = ['timezone', 'address' ,'status_by_type', 'status_by' ,'servee_info', 'order_id', 'job_number', 'date', 'time', 'status_id', 'status_name','child_status_id', 'related_orders', 'field_attempt', 'internal', 'note', 'email_note'];

    public function relatedStatusBy()
    {
        if ($this->status_by_type === self::STATUS_BY_TYPE_SERVER || $this->status_by_type === self::STATUS_BY_TYPE_VENDOR) {
            return $this->belongsTo(ProcessServer::class, 'status_by', 'id');
        }

        return $this->belongsTo(Admin::class, 'status_by', 'id');
    }
    public function subpoena_status()
    {
        return $this->belongsTo(SubpoenaStatus::class, 'status_id', 'id');
    }
    public function status()
    {
        return $this->belongsTo(ProcessServerStatus::class, 'status_id', 'id');
    }

    
    public function child_status()
    {
        return $this->belongsTo(ProcessServerStatus::class, 'child_status_id', 'id');
    }

    public function subpoena_child_status()
    {
        return $this->belongsTo(SubpoenaStatus::class, 'child_status_id', 'id');
    }
}
