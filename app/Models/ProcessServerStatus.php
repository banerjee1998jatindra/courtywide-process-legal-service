<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessServerStatus extends Model
{
    use HasFactory;

    const STATUS_PENDING = 'pending';
    const STATUS_RECEIVED = 'received';
    const STATUS_DISPATCHED = 'dispatched';
    const STATUS_CLOSED = 'closed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_EXECUTED = 'executed';
    const STATUS_COMPLETED = 'completed';
    const STATUS_REQUEST = 'request';

    const POSTED = 'posted';
    const PERSONALLY_SERVED = 'personally_served';
    const SUB_SERVED = 'sub_served';
    const NOT_SERVED = 'not_served';
    const HOLD = 'hold';

    const MAILING_SERVICE = 'mailing_service';
    const PHOTO_ATTATCHEMENT = 'photo_attachment';
    const SUB_SERVICE_INDIVIDUAL = 'sub_service_individual';
    const SUB_SERVICE_BUSINESS = 'sub_service_business';

    protected $table = 'process_servers_status';
    protected $fillable = ['execution_type', 'parent_id', 'name', 'type', 'additional_info', 'additional_info_placeholder', 'required', 'role'];

    public function manner_of_service()
    {
        return $this->belongsTo(MannerOfService::class, 'execution_type', 'slug');
    }
}
