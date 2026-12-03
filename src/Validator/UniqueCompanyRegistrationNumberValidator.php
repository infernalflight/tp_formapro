<?php

namespace App\Validator;

use App\Repository\CompanyRepository;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class UniqueCompanyRegistrationNumberValidator extends ConstraintValidator
{
    public function __construct(
        private CompanyRepository $repository,
        private RequestStack $requestStack,
    ) {}

    public function validate(mixed $value, Constraint $constraint): void
    {

        // Nom du paramètre de route : adaptez ({id}, {book}, ...)
        $currentId = $this->requestStack->getCurrentRequest()?->attributes->get('id');

        $existing = $this->repository->findOneBy(['registrationNumber' => $value->registrationNumber]);

        if ($existing && (string) $existing->getId() !== (string) $currentId) {
            $this->context->buildViolation($constraint->message)
                ->atPath('registrationNumber')
                ->addViolation();
        }
    }
}
