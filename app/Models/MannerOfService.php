<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MannerOfService extends Model
{
    use HasFactory;
    protected $table = 'manner_of_services';
    protected $fillable = ['name', 'type', 'slug'];
    
    const PERSONALLY_SERVED = 'personally_served';
    const PERSONALLY_SERVED_AGENT = 'personally_served_agent';
    const NOT_FOUND = 'not_found';
    const DILIGENCE = 'diligence';
    const SUB_SERVED = 'sub_served';
    const POSTED = 'posted';
    const MAILING = 'mailing';
    const CERTRIFIED_MAILING = 'certified_mailing';
    const FAX = 'fax';
}
