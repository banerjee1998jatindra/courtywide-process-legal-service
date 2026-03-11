<?php

namespace App\Helpers;

use DateTime;
use DateTimeZone;

class BusinessDayHelper
{
    public static function getFutureTime($time)
    {
        return strtotime($time);
    }

    public static function getNextBusinessDayAndTime($hoursToAdd)
    {
        $timezone = new DateTimeZone(env('DEFAULT_TIMEZONE'));
        $startBusinessHour = 9; // 9 AM
        $endBusinessHour = 17;  // 5 PM

        // Get the current time
        $currentTime = new DateTime('now', $timezone);
        $currentHour = (int)$currentTime->format('H');
        $currentDay = (int)$currentTime->format('N'); // 1 (for Monday) through 7 (for Sunday)

        // Adjust the current time to start from the next business hour if it's after business hours
        if ($currentHour >= $endBusinessHour) {
            $currentTime->modify('+1 day')->setTime($startBusinessHour, 0);
            $currentDay = (int)$currentTime->format('N');
        } else {
            $currentTime->setTime($startBusinessHour, 0);
        }

        // Calculate the total days and remaining hours based on 24-hour days
        $totalDays = intdiv($hoursToAdd, 24);
        $remainingHours = $hoursToAdd % 24;

        // Add total days (excluding weekends)
        while ($totalDays > 0) {
            $currentTime->modify('+1 day');
            $currentDay = (int)$currentTime->format('N');
            if ($currentDay < 6) { // 6 and 7 are Saturday and Sunday
                $totalDays--;
            }
        }

        // Add remaining hours
        $currentTime->modify("+{$remainingHours} hours");
        $currentHour = (int)$currentTime->format('H');
        $currentDay = (int)$currentTime->format('N');

        // Adjust if the end time goes beyond business hours
        if ($currentHour >= $endBusinessHour) {
            $extraHours = $currentHour - $endBusinessHour;
            $currentTime->modify('+1 day')->setTime($startBusinessHour, 0)->modify("+{$extraHours} hours");
            $currentDay = (int)$currentTime->format('N');
            while ($currentDay >= 6) {
                $currentTime->modify('+1 day')->setTime($startBusinessHour, 0);
                $currentDay = (int)$currentTime->format('N');
            }
        }

        // Adjust if the end time is on a weekend
        while ($currentDay >= 6) {
            $currentTime->modify('+1 day')->setTime($startBusinessHour, 0);
            $currentDay = (int)$currentTime->format('N');
        }

        // Return the formatted date and time
        $dayDate = $currentTime->format('l, F j, Y');
        $time = $currentTime->format('g A');
        return "$dayDate at $time";
    }

    public static function getSelectedBusinessDayAndTime($hoursToAdd, $startDateTime)
    {
        $startBusinessHour = 9; // 9 AM
        $endBusinessHour = 17;  // 5 PM
    
        // Use the passed $startDateTime string as the starting point
        $currentTime = DateTime::createFromFormat('l, F j, Y \a\t g A', $startDateTime);
        if (!$currentTime) {
            return "Invalid start date format.";
        }
    
        $currentHour = (int)$currentTime->format('H');
        $currentDay = (int)$currentTime->format('N');

        // Adjust the current time to start from the next business hour if it's after business hours
        if ($currentHour >= $endBusinessHour) {
            $currentTime->modify('+1 day')->setTime($startBusinessHour, 0);
            $currentDay = (int)$currentTime->format('N');
        } elseif ($currentHour < $startBusinessHour) {
            // If before business hours, set it to startBusinessHour
            $currentTime->setTime($startBusinessHour, 0);
        }

        // Calculate the total days and remaining hours based on 24-hour days
        $totalDays = intdiv($hoursToAdd, 24);
        $remainingHours = $hoursToAdd % 24;

        // Add total days (excluding weekends)
        while ($totalDays > 0) {
            $currentTime->modify('+1 day');
            $currentDay = (int)$currentTime->format('N');
            if ($currentDay < 6) { // 6 and 7 are Saturday and Sunday
                $totalDays--;
            }
        }

        // Add remaining hours
        $currentTime->modify("+{$remainingHours} hours");
        $currentHour = (int)$currentTime->format('H');
        $currentDay = (int)$currentTime->format('N');

        // Adjust if the end time goes beyond business hours
        if ($currentHour >= $endBusinessHour) {
            $extraHours = $currentHour - $endBusinessHour;
            $currentTime->modify('+1 day')->setTime($startBusinessHour, 0)->modify("+{$extraHours} hours");
            $currentDay = (int)$currentTime->format('N');
            while ($currentDay >= 6) {
                $currentTime->modify('+1 day')->setTime($startBusinessHour, 0);
                $currentDay = (int)$currentTime->format('N');
            }
        }

        // Adjust if the end time is on a weekend
        while ($currentDay >= 6) {
            $currentTime->modify('+1 day')->setTime($startBusinessHour, 0);
            $currentDay = (int)$currentTime->format('N');
        }

        // Return the formatted date and time in the format "Monday, September 30, 2024 at 9 AM"
        return $currentTime->format('l, F j, Y \a\t g A');
    }

}
