<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class order extends Model
{
    use HasFactory;

    const STATUS_DRAFT = 'draft';
    const STATUS_INCOMING = 'incoming';
    const STATUS_PENDING = 'pending';
    const STATUS_EXECUTED = 'executed';
    const STATUS_COMPLETED = 'completed';

    const SIMPLIFILE_REQUESTED = 'REQUESTED';

    const TYPE_PROCESS_SERVING = 'process_serving';
    const TYPE_SUBPOENA_FORM = 'subpoena_form';
    const TYPE_ERECORDING_FORM = 'erecord_form';

    protected $fillable = ['user_id',
                           'email_sent',
                           'ldmax_id', 
                           'b_code',
                           'case_id', 
                           'l_client',
                           'order_id', 
                           'attempt_time',
                           'internal_reference_number',
                           'status',
                           'simplifile_status',
                           'notification', 
                           'attempt_type',
                           'order_type',
                           'ca_court',
                           'court_zipcode',
                           'non_ca_court',
                           'ca_court_address',
                           'non_ca_court_address',
                           'state',
                           'zipcode',
                           'country',
                           'plaintiff_name',
                           'defendant_name',
                           'applicant_name',
                           'attorney_for',
                           'other_applicant_type',
                           'package_name',
                           'county_id',
                           'simplifile_id',
                            'record_rejection_reason',
                           'docs_id',
                           'doc_check',
                           'add_check'
                        ];

    public function county()
    {
        return $this->belongsTo(ERecordingCounties::class, 'county_id', 'recipientID');
    }

    public function case()
    {
        return $this->belongsTo(CourtCase::class);
    }

    public function e_records()
    {
        return $this->hasMany(ERecord::class);
    }

    public function subpoena_court()
    {
        return $this->belongsTo(SubpoenaCourt::class, 'ca_court', 'id');
    }

    public function all_status()
    {
        return $this->hasMany(OrderStatus::class, 'order_id', 'id')->orderBy('id', 'desc');
    }
    
    public function attorney()
    {
        return $this->belongsTo(CourtCase::class, 'case_id', 'id')
                    ->with('attorney_info');
    }

    public function documents()
    {
        return $this->hasMany(document::class);
    }

    public function parties()
    {
        return $this->hasMany(party::class);
    }

    public function posInformations()
    {
        return $this->hasMany(PosInformation::class);
    }

    public function servees()
    {
        return $this->hasMany(serve::class);
    }
    
    public function serveAddress()
    {
        return $this->hasOne(ServeAddress::class);
    }

    public function plaintiffParty()
    {
        return $this->hasOne(party::class)->where('role_type', 'plaintiff');
    }

    public function defendantParty()
    {
        return $this->hasOne(party::class)->where('role_type', 'defendant');
    }

    public function leadParty()
    {
        return $this->hasOne(Party::class)->where('l_client', 'yes');
    }
    
    public function jobStatus()
    {
        return $this->hasMany(OrderJobsStatus::class);
    }
    
    public function user()
    {
        return $this->belongsTo(admin::class);
    }
    
  
    public function order_setting()
    {
        return $this->hasMany(OrderSettings::class, 'order_id', 'id');
    }
    
    public function subpoena_form()
    {
        return $this->hasMany(SubpoenaServee::class, 'order_id', 'id');
    }
    
    public function ca_court()
    {
        return $this->belongsTo(SubpoenaCourt::class, 'ca_court', 'id');
    }
    public function non_ca_courts()
    {
        return $this->belongsTo(Court::class, 'non_ca_court', 'id');
    }

    public function order_files()
    {
        return $this->hasMany(OrderFile::class);
    }
}
