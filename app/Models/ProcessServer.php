<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProcessServer extends Model
{
    use HasFactory;
    protected $table = 'process_servers';

    const ROLE_SERVER_VENDOR = 'vendor';
    const ROLE_SERVER_AFFILIATE = 'affiliate';
    const ROLE_SERVER_VENDOR_AFFILIATE = 'vendor affiliate';

    const REGISTERED_AS_OWNER = 'Owner';
    const REGISTERED_AS_EMPLOYEE = 'Employee';
    const REGISTERED_AS_INDEPENDENT_CONTRACTOR = 'Independent Contractor';

    const ACCOUNT_STATUS_ACTIVE = 'Active';
    const ACCOUNT_STATUS_INACTIVE = 'Inactive';

    const A_REGISTERED_CALIFORNIA_PROCESS_SERVER = 'A registered California process server';
    const EXEMPT_FROM_REGISTRATION_UNDER_BUSINESS_AND_PROFESSIONS_CODE_SECTION_22350_B = 'Exempt from registration under Business and Professions Code section 22350(b).';
    const NOT_A_REGISTERED_CALIFORNIA_PROCESS_SERVER = 'Not a registered California process server';
    const I_AM_LICENSED_PROCESS_SERVER = "I am licensed Process Server";
    const I_AM_NOT_LICENSED_PROCESS_SERVER = "I am not a licensed process server";
    

    const STATUS_ACTIVE = 'Active';
    const STATUS_INACTIVE = 'Inactive';

    protected $fillable = [
        'vendor_id',
        'affiliate',
        'password',
        'role',
        'registered_as',
        'name',
        'attention',
        'street_address_1',
        'street_address_2',
        'city',
        'state',
        'state_id',
        'county_id',
        'zip_code',
        'email',
        'phone',
        'notes',
        'sign_type',
        'signature',
        'field_agent',
        'first_name',
        'last_name',
        'company_name',
        'registration_state',
        'registration_county',
        'registration_no',
        'registration_expiry_date',
        'office_phone',
        'mobile_carrier',
        'service_type',
        'driving_license_number',
        'driver_license_image',
        'coverage_area_fees_details',
        'process_server_license_image',
        'copy_of_bond',
        'corporate_filing_documents',
        'w9',
        'status'
    ];

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function mobile_carriers()
    {
        return $this->belongsTo(MobileCarrier::class, 'mobile_carrier', 'id');
    }
    
    public function serveCoverageArea()
    {
        return $this->hasMany(ServeCoverageArea::class, 'server_id', 'id');
    }

    public function orderJobStatus()
    {
        return $this->hasMany(OrderJobsStatus::class, 'server_id', 'id');
    }
    public function company()
    {
        return $this->belongsTo(ProcessServer::class, 'vendor_id', 'id');
    }

    public function state_details()
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }
}
