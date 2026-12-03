<?php

namespace App\Validator;

use App\Repository\TrainingSessionRepository;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;

class UniqueSessionEntityValidator extends ConstraintValidator
{
    public function __construct(
        private TrainingSessionRepository $repository,
        private RequestStack $requestStack,
    ) {}

    public function validate(mixed $value, Constraint $constraint): void
    {

        // Nom du paramètre de route : adaptez ({id}, {book}, ...)
        $currentId = $this->requestStack->getCurrentRequest()?->attributes->get('id');

        $existing = $this->repository->findOneBy(['title' => $value->title, 'startsAt' => $value->startsAt]);

        if ($existing && (string) $existing->getId() !== (string) $currentId) {
            $this->context->buildViolation($constraint->message)
                ->atPath('title')
                ->addViolation();
        }
    }
}
