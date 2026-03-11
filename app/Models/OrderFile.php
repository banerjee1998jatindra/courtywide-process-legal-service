<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderFile extends Model
{
    use HasFactory;
    
    protected $table = "order_files";
    protected $fillable = [
         'order_id',
         "servee_id",
         "order_type",
         "file_type",
         "file_name",
         "file_path",
         "attachment_no"
    ];
    const SUBPOENA = 'subpoena';
    const FOREIGN_SUBPOENA = 'foreign_subpoena';

    // Add an accessor for original_name
    public function getOriginalNameAttribute()
    {
        switch ($this->file_type) {
            case SubpoenaForm::SUBP_030:
                return SubpoenaForm::SUBP_030_TEXT;
            case SubpoenaForm::SUBP_035:
                return SubpoenaForm::SUBP_035_TEXT;
            case SubpoenaForm::SUBP_040:
                return SubpoenaForm::SUBP_040_TEXT;
            case SubpoenaForm::SUBP_045:
                return SubpoenaForm::SUBP_045_TEXT;
            case SubpoenaForm::MC_025:
                return SubpoenaForm::MC_025_TEXT;
            default:
                return 'Unknown Form';
        }
    }
}