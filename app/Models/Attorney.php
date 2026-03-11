<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attorney extends Model
{
    use HasFactory;
    protected $table = 'attornies';
    protected $fillable = ['ldmax_id','temp_password', 'owner_id', 'admin_id', 'name', 'email', 'phone', 'b_id', 'firm_name', 'street_address', 'city', 'state', 'zip'];

    public function state_details()
    {
        return $this->hasOne(State::class, 'name', 'state');
    }
}
