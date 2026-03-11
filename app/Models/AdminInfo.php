<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Admin;

class AdminInfo extends Model
{
    use HasFactory;

    protected $table = 'admin_info';

    protected $fillable = [
        'admin_id',
        'type_of_account',
        'address',
        'account_name',
        'address2',
        'office_id',
        'primary_contact_name',
        'primary_contact_email',
        'primary_contact_phone_number',
        'secondary_contact_name',
        'secondary_contact_email',
        'secondary_contact_phone_number',
        'notes',
        'payment_status',
        'payment_frequency',
        'pre_auth',
        'billing_name',
        'billing_email',
        'billing_phone',
        'billing_code_on_invoice',
        'payment_token',
        'stax_customer_id',
        'billing_state',
        'billing_city',
        'referral',
        'referral_other',
        'account_status',
        'payment_type',
        'job_title',
        'office_id',
        'mobile_number',
        'state',
        'state_id',
        'city',
        'zip',
        'auto_assign_orders',
        'process_reg',
        'reg_state',
        'reg_county_id',
        'expiration_date',
        'skype_id',
        'sign_type',
        'signature_image',
        'service_type',
        'registered_as',
        'county',
        'county_id'
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function paymentFrequency()
    {
        return $this->belongsTo(PaymentFrequency::class, 'payment_frequency', 'id');
    }

    public function office()
    {
        return $this->belongsTo(Office::class);
    }

    public function getSignatureImageUrlAttribute()
    {
        return $this->signature_image 
            ? route('awsTemporaryImageUrl', ['name' => base64_encode($this->signature_image)]) 
            : null;
    }
}