<?php
namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class EmployeeDto
{
    public function __construct(
        #[Assert\NotBlank, Assert\Length(min: 2, max: 100)]
        public readonly string $fullName,
        #[Assert\Length(max: 100)]
        public readonly ?string $jobTitle = null,
    ) {
    }
}
