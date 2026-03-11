<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubpoenaServee extends Model
{
    use HasFactory;
    protected $table = 'subpoena_servee';
    protected $fillable = ['servee_id', 'subpoena_id','order_id'];
    
    public function form()
    {
        return $this->hasOne(SubpoenaForm::class,'id','subpoena_id');
    }
}
