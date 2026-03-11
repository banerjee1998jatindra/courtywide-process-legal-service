<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class document extends Model
{
    use HasFactory;
    protected $fillable = ['pos', 'servee_id', 'order_id', 'case_no', 'type', 's_no', 'd_t_u', 'd_title', 'document','s_d'];

    const DOCUMENT_SUBP_PROOF = 'subp_proof';
    const COURT_DISPATCH = 'court_dispatch';
    const SERVICE_DISPATCH = 'service_dispatch';
}