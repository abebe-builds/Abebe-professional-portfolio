<?php

namespace App\Rules;

use App\Services\EmailExistenceChecker;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ExistingEmail implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || $value === '') {
            return;
        }

        $status = app(EmailExistenceChecker::class)->check($value);

        if ($status === EmailExistenceChecker::STATUS_INVALID) {
            $fail('We could not verify that this email address exists. Please check for typos or enter an active email address.');
        }
    }
}
