<?php
namespace App\Dto;

use App\Validator\UniqueSessionEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueSessionEntity(groups: ['post', 'put'])]
final class SessionDto
{
    public function __construct(

        #[Assert\NotBlank(groups: ['post', 'put'])]
        #[Assert\Length(min: 3, max: 150, groups: ['post', 'put'])]
        public readonly string $title,

        #[Assert\GreaterThan('now', message: 'La date de début doit être dans le futur.', groups: ['post', 'put'])]
        public readonly \DateTimeImmutable $startsAt,

        #[Assert\Positive(groups: ['post', 'put'])]
        public readonly int $categoryId,

        #[Assert\Length(max: 2000, groups: ['post', 'put'])]
        public readonly ?string $description = null,

        #[Assert\Range(min: 1, max: 200, groups: ['post', 'put'])]
        public readonly int $capacity = 12,
    ) {
    }
}
