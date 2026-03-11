<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubpoenaCourt extends Model
{
    use HasFactory;

    protected $table = 'subpoena_courts';

    protected $fillable = [
        'county_name',
        'courthouse_name',
        'address',
        'city',
        'state',
        'zip_code',
        'phone_number',
        'filing_method'
    ];
}
