<?php

namespace App\Helpers;

use DateTime;
use DateTimeZone;

class StaxHelper
{
    public static function getPaymentInfo($paymentToken)
    {
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, env('STAX_BACKEND_ENDPOINT') . "payment-method/" . $paymentToken);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);

        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            "Content-Type: application/json",
            "Authorization: Bearer " . env('STAX_BACKEND_KEY'),
            "Accept: application/json"
        ));

        $response = curl_exec($ch);
        curl_close($ch);

        return $response;
    }
}