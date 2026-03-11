<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderJobsStatus extends Model
{
    use HasFactory;

    const STATUS_INCOMING = 'incoming';
    const STATUS_PENDING = 'pending';
    const STATUS_EXECUTED = 'executed';
    const STATUS_COMPLETED = 'completed';
    const STATUS_SUBMITTED = 'submitted';

    const ORDER_TYPE_ON_DEMAND = 'On Demand Service';
    const ORDER_TYPE_ROUTINE = 'Routine Service';
    const ORDER_TYPE_URGENT = 'Urgent Service';
    const ORDER_TYPE_PRIORITY = 'Priority Service';

    const STATUTORY_FOR_WITNESS_FEES = 'Witness Fees';
    const STATUTORY_FOR_VOID = 'Void';
    const STATUTORY_FOR_PUBLIC_ENTITY = 'Public Entity';
    const STATUTORY_FOR_MISC_FEES = 'Misc Fees';
    
    const SERVER_ROLE_SERVER = 'server';
    const SERVER_ROLE_STAFF = 'staff';

    protected $table = 'order_job_status';
    protected $fillable = ['unit', 'address_type', 'business_name', 'final_amount', 'completed_info', 'post_batch_id', 'pay_batch_id', 'closed_at', 'state', 'city', 'zip_code', 'mailed_by', 'hearing_date', 'hearing_time', 'instructions', 'order_number', 'address', 'servee_id', 'office_id', 'post_date', 'payment_date', 'attempt_type', 'attempt_date', 'attempt_time', 'hold_until', 'proof_type', 'servee_info', 'work_order', 'service_copy', 'status', 'order_id', 'job_id', 'ldmax_id', 'posted', 'charged', 'failed', 'payment_details', 'amount', 'processing_fee', 'invoice_id', 'job_details', 'vendor_id', 'vendor_role', 'server_id', 'server_role', 'serve_id'];

    public function order_fees()
    {
        return $this->hasMany(OrderFee::class, 'job_id', 'job_id');
    }

    public function order()
    {
        return $this->belongsTo(order::class);
    }

    public function all_status()
    {
        return $this->hasMany(OrderStatus::class, 'job_number', 'job_id')->orderBy('id', 'desc');
    }

    public function settings()
    {
        return $this->hasMany(JobSettings::class, 'job_number', 'job_id');
    }

    public function server()
    {
        return $this->hasOne(ProcessServer::class, 'id', 'server_id');
    }

    public function staff()
    {
        return $this->hasOne(admin::class, 'id', 'server_id');
    }

    public function servee()
    {
        return $this->belongsTo(serve::class);
    }

    public function proofType()
    {
        return $this->belongsTo(ProofType::class);
    }

    public function orderJobSettings()
    {
        return $this->hasMany(OrderJobSettings::class, 'order_job_status_id', 'id');
    }

    public function orderAttorneyAddress()
    {
        return $this->hasOne(OrderAttorneyAddress::class, 'order_job_status_id', 'id');
    }

    public function posInformations()
    {
        return $this->hasMany(PosInformation::class, 'order_job_status_id', 'id');
    }
    
    public function state_details()
    {
        return $this->hasOne(State::class, 'name', 'state');
    }

    public function office()
    {
        return $this->hasOne(Office::class, 'id', 'office_id');
    }
    public function zip()
    {
        return $this->hasOne(Zip::class, 'zip_code', 'zip_code');
    }
    public function vendor()
    {
        return $this->hasOne(ProcessServer::class, 'id', 'vendor_id');
    }
}
