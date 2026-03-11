<?php

namespace App\Helpers;

use DateTime;
use DateTimeZone;

class StringHelper
{
    public static function convertKeyToPlainText($str)
    {
        // Replace underscores with spaces
        $str = str_replace('_', ' ', $str);

        // Convert to title case (capitalize each word)
        $str = ucwords(strtolower($str));

        return $str;
    }

    public static function convertIntegerToFloat($value)
    {
        return number_format((float) $value, 2);
    }

    public static function generateUniqueIdWithPrefix($prefix)
    {
        return uniqid($prefix, true);
    }
}