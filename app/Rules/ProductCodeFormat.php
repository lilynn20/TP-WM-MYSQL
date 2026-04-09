<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ProductCodeFormat implements Rule
{
    public function passes($attribute, $value): bool
    {
        return preg_match('/^PROD-\d{3}$/', $value) === 1;
    }

    public function message(): string
    {
        return 'Le code produit doit être au format PROD-001.';
    }
}
