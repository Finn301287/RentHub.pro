<?php

namespace App\Rules;

use App\Models\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Accepts local or international numbers such as 09171234567, 0917 123 4567
 * or +63 917 123 4567 (spaces, dashes and brackets are ignored).
 */
class PhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $clean = User::cleanPhone((string) $value);

        if (!preg_match('/^\+?[0-9]{10,13}$/', $clean)) {
            $fail('Enter a valid contact number, for example 0917 123 4567 or +63 917 123 4567.');
        }
    }
}
