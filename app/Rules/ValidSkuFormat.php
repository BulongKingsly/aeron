<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidSkuFormat implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $normalized = strtoupper(trim((string) $value));

        if (! preg_match('/^[A-Z0-9]{2,6}-[A-Z0-9]{2,6}(-[A-Z0-9]{1,6})?$/', $normalized)) {
            $fail('The :attribute must use hyphen-separated alphanumeric segments (for example, ARN-POD-001).');
        }
    }
}
