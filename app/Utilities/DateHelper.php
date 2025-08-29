<?php

namespace App\Utilities;

use DateTime;

class DateHelper
{
    public static function formatDateTime($dateString)
    {
        $date = DateTime::createFromFormat('Ymd H i s', $dateString);
        return $date->format('d-m-Y h:i A');
    }
}
