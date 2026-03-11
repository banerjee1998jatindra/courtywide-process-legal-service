<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZipCode extends Model
{
    use HasFactory;

    public function subpoena_courts()
    {
        return $this->hasOne(SubpoenaCourt::class, 'county_name', 'county')->orderBy('id', 'desc');
    }
}
