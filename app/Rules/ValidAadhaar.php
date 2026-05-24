<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Custom Aadhaar Validation Rule
 * Syllabus: Custom Validation Rules
 *
 * - Must be exactly 12 digits
 * - Must not start with 0 or 1
 * - Luhn-like checksum verification (simplified)
 */
class ValidAadhaar implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Rule 1: Must be exactly 12 digits
        if (!preg_match('/^\d{12}$/', $value)) {
            $fail('The :attribute must be exactly 12 numeric digits.');
            return;
        }

        // Rule 2: Cannot start with 0 or 1
        if (in_array($value[0], ['0', '1'])) {
            $fail('The :attribute is not a valid Aadhaar number (cannot start with 0 or 1).');
            return;
        }

        // Rule 3: Verhoeff checksum algorithm for Aadhaar
        if (!$this->verhoeffCheck($value)) {
            $fail('The :attribute checksum is invalid. Please enter a valid Aadhaar number.');
        }
    }

    /**
     * Simplified Verhoeff checksum check.
     * (Real Aadhaar uses Verhoeff algorithm)
     */
    private function verhoeffCheck(string $number): bool
    {
        // Multiplication table d
        $d = [
            [0,1,2,3,4,5,6,7,8,9],
            [1,2,3,4,0,6,7,8,9,5],
            [2,3,4,0,1,7,8,9,5,6],
            [3,4,0,1,2,8,9,5,6,7],
            [4,0,1,2,3,9,5,6,7,8],
            [5,9,8,7,6,0,4,3,2,1],
            [6,5,9,8,7,1,0,4,3,2],
            [7,6,5,9,8,2,1,0,4,3],
            [8,7,6,5,9,3,2,1,0,4],
            [9,8,7,6,5,4,3,2,1,0],
        ];

        // Permutation table p
        $p = [
            [0,1,2,3,4,5,6,7,8,9],
            [1,5,7,6,2,8,3,0,9,4],
            [5,8,0,3,7,9,6,1,4,2],
            [8,9,1,6,0,4,3,5,2,7],
            [9,4,5,3,1,2,6,8,7,0],
            [4,2,8,6,5,7,3,9,0,1],
            [2,7,9,3,8,0,6,4,1,5],
            [7,0,4,6,9,1,3,2,5,8],
        ];

        $c = 0;
        $digits = array_reverse(str_split($number));

        foreach ($digits as $i => $digit) {
            $c = $d[$c][$p[$i % 8][(int)$digit]];
        }

        return $c === 0;
    }
}
