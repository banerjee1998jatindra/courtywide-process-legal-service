<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zip extends Model
{
    use HasFactory;
    protected $fillable = ['state_id','county_id','city_id','name'];
    
    public function state()
    {
        return $this->belongsTo(State::class);
    }
    
    public function county()
    {
        return $this->belongsTo(County::class);
    }
    
    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function serveCoverageArea()
    {
        return $this->hasMany(ServeCoverageArea::class);
    }

    public function agentCoverageArea()
    {
        return $this->hasMany(AgentCoverageArea::class);
    }
}
