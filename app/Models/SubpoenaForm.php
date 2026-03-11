<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubpoenaForm extends Model
{
    use HasFactory;

    const SUBP_030 = 'subp_030';
    const SUBP_035 = 'subp_035';
    const SUBP_040 = 'subp_040';
    const SUBP_045 = 'subp_045';
    const MC_025 = 'mc_025';

    const SUBP_030_TEXT = 'Subpoena 030 Form';
    const SUBP_035_TEXT = 'Subpoena 035 Form';
    const SUBP_040_TEXT = 'Subpoena 040 Form';
    const SUBP_045_TEXT = 'Subpoena 045 Form';
    const MC_025_TEXT = 'MC 25 Form';

    const STATUS_ACTIVE = 'Active';
    const STATUS_INACTIVE = 'Inactive';

    protected $table = 'subpoena_forms';
    protected $fillable = ['form_name', 'file_path'];
}
