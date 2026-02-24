<?php

namespace App\Validation;

class CustomRules
{
    public function nip_format(string $str): bool
    {
        return preg_match('/^EMP-\d{3}$/', $str) === 1;
    }
    
    public function salary_range(string $str): bool
    {
        $salary = (float) $str;
        return $salary >= 1000000 && $salary <= 100000000;
    }
}