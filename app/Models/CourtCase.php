<?php

namespace App\Models;

use App\Http\Controllers\XmlCallController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourtCase extends Model
{
    use HasFactory;
    protected $table = 'ccases';
    protected $fillable = ['b_code', 'order_id', 'case_no', 'case_title', 'jurisdiction', 'attorney'];

    public function orders()
    {
        return $this->hasMany(order::class, 'case_id', 'id');
    }
    
    public function attorney_info()
    {
        return $this->belongsTo(Attorney::class, 'attorney', 'name');
    }

    public function jurisdiction_info()
    {
        return $this->belongsTo(Court::class, 'jurisdiction', 'id');
    }

    public function fetchCourt($order, $jurisdictionId)
    {
        if ($order->order_type == order::TYPE_PROCESS_SERVING) {
            $jurData = XmlCallController::allCourts();
            $jurData = json_decode(json_encode($jurData), true);

            // Check if 'Court' exists in $jurData
            if (isset($jurData['Court'])) {
                $data = [];
                foreach ($jurData['Court'] as $key => $val) {
                    $data[$val['CourtID']] = $val;
                }

                // Check if $jurisdictionId exists in $data and contains 'Court'
                if (isset($data[$jurisdictionId]) && isset($data[$jurisdictionId]['Court'])) {
                    return $data[$jurisdictionId]['Court'];
                }
            }

            // Return null if data is missing or invalid
            return null;
        } else {
            $court = Court::where('id', $jurisdictionId)->first();

            return $court ? $court->court_name : null;
        }
    }

}
