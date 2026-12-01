<?php

namespace App\Rules;

use App\Services\LandGeometryService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ValidLandBoundary implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $errors = app(LandGeometryService::class)->validationErrors($value);

        foreach ($errors as $error) {
            $fail($error);
        }
    }
}
