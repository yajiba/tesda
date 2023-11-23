<?php
// app/SchoolYearHelper.php

namespace App;

class SchoolYearHelper
{
    public static function getSchoolYear()
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;

        if ($currentMonth >= 6 && $currentMonth <= 12) {
            // If the current month is between June (6) and December (12)
            // School year is current year to next year
            $schoolYear = $currentYear . '-' . ($currentYear + 1);
        } elseif ($currentMonth >= 1 && $currentMonth <= 5 && date('m', strtotime("June $currentYear")) == '06') {
            // If the current month is between January (1) and May (5),
            // and the current year is equal to the next year starting from June
            // School year is previous year to current year
            $schoolYear = ($currentYear - 1) . '-' . $currentYear;
        } else {
            // For any other month, handle as needed
            $schoolYear = 'Not Applicable';
        }
    
        return $schoolYear;
    
    }
}

?>