<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class EmailHasLetter implements ValidationRule
{
    /**
     * Ensure the email local-part contains at least one alphabetic character.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! preg_match('/^[^@]*[a-zA-Z][^@]*@/', $value)) {
            $fail('The :attribute must contain at least one letter before the @ symbol.');
        }
    }
}
