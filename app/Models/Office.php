<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Office extends Model
{
    use HasFactory;

    const STATUS_ACTIVE = 'Active';
    const STATUS_INACTIVE = 'Inactive';

    protected $fillable = ['name', 'street_address_1', 'street_address_2', 'state', 'city', 'zip', 'contact_name', 'email', 'phone', 'fax', 'status'];

    public function office_hours()
    {
        return $this->hasMany(OfficeHour::class);
    }
}
