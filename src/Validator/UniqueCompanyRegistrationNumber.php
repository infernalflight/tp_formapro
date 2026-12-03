<?php

namespace App\Validator;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
class UniqueCompanyRegistrationNumber extends Constraint
{
    public string $message = 'Ce SIRET existe déjà.';

    public function getTargets(): string|array
    {
        return self::CLASS_CONSTRAINT;
    }
}
