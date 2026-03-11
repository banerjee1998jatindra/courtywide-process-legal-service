<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderAttorneyAddress extends Model
{
    use HasFactory;
    protected $table = 'order_attorney_address';
    protected $fillable = ['order_job_status_id','attorney_id', 'address', 'state', 'zip', 'city'];

    public function state_details()
    {
        return $this->hasOne(State::class, 'name', 'state');
    }
}
