<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class CheckAge implements Rule
{
    public function passes($attribute, $value)
    {
        // Calculate the date 15 years ago from today
        $minimumAgeDate = now()->subYears(15);

        // Convert the given date string to a DateTime instance
        $birthdate = \DateTime::createFromFormat('Y-m-d', $value);

        // Compare the birthdate with the minimum age date
        return $birthdate <= $minimumAgeDate;
    }

    public function message()
    {
        return 'The :attribute must be at least 15 years old.';
    }
}
