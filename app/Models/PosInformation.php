<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosInformation extends Model
{
    use HasFactory;
    protected $table = 'pos_informations';
    protected $fillable = ['order_id',
                           'order_job_status_id',
                           'servee_name',
                           'servee_type',
                           'address', 
                           'user_id',
                           'proof_type_id', 
                           'capacity_id',
                           'order_id', 
                           'manner_of_service_id',
                           'jurisdiction',
                           'address_type',
                           'pos_form_id',
                           'document_id',
                           'order',
                           'status'
                        ];

    protected $appends = ['user_details'];

    public function documents()
    {
        return $this->belongsTo(document::class, 'document_id', 'id');
    }

    public function proofTypes()
    {
        return $this->belongsTo(ProofType::class, 'proof_type_id', 'id');
    }

    public function users()
    {
        return $this->belongsTo(admin::class, 'user_id', 'id');
    }

    public function capacities()
    {
        return $this->belongsTo(Capacity::class, 'capacity_id', 'id');
    }

    public function services()
    {
        return $this->belongsTo(MannerOfService::class, 'manner_of_service_id', 'id');
    }

    public function posForms()
    {
        return $this->belongsTo(ProcessServingForm::class, 'pos_form_id', 'id');
    }

    public function server()
    {
        return $this->hasOne(ProcessServer::class, 'id', 'user_id');
    }

    public function staff()
    {
        return $this->hasOne(admin::class, 'id', 'user_id');
    }

    public function getUserDetailsAttribute()
    {
        if ($this->user_role === OrderStatus::STATUS_BY_TYPE_SERVER) {
            return $this->server;
        } else {
            return $this->staff;
        }
    }
}
