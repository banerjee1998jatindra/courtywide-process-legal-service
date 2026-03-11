<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentRecords extends Model
{
    use HasFactory;

    protected $fillable = ['county_id', 'e_record_id', 'name', 'status', 'document'];

    const STATUS_ACTIVE = 'Active';
    const STATUS_INACTIVE = 'Inactive';
}
