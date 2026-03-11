<?php

namespace App\Helpers;

use App\Models\OrderFee;
use Illuminate\Support\Str;

class CustomHelpers
{
    public static function cleanPhoneInput($string)
    {
        return preg_replace('/[^0-9]/', '', $string);
    }

    public static function filterOrderFees($order_job_status_id, $statutory_fee_for) {
        return OrderFee::where([['job_id', $order_job_status_id], ['for', $statutory_fee_for]])->get();
    }
}

?>