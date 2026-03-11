<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\AdminInfo;

class admin extends Model
{
    use HasFactory;

    protected $fillable = [
        'verified',
        'owner_id',
        'organization_name',
        'password',
        'name',
        'email',
        'phone',
        'role',
        'attorney',
        'email_verify_code',
        'open_credit',
        'open_credit_verify',
        'quickbooks_customer_id',
        'signature',
        'account_status'
    ];

    const ROLE_SUPER_ADMIN = 'super_admin';
    const ROLE_ATTORNEY_ADMIN = 'attorney_admin';
    const ROLE_STAFF_ADMIN = 'staff_admin';
    const ROLE_ATTORNEY_STAFF_MEMBER = 'attorney_staff_member';
    const ROLE_STAFF_MEMBER = 'staff_member';

    const ROLE_OWNER_ADMIN = 'owner_admin';
    const ROLE_STAFF = 'staff';

    const ACCOUNT_STATUS_ACTIVE = 'Active';
    const ACCOUNT_STATUS_INACTIVE = 'Inactive';

    public function adminInfo()
    {
        return $this->hasOne(AdminInfo::class);
    }

    public function admin_info_single()
    {
        return $this->hasOne(AdminInfo::class);
    }

    public function attorney_info()
    {
        return $this->hasOne(Attorney::class);
    }

}
