<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AgentCoverageArea extends Model
{
    use HasFactory;
    protected $fillable = ['zip_id','serve_coverage_area_id','agent_id', 'server_id'];
}
