<?php
namespace App\Dto;

use App\Validator\UniqueCompanyRegistrationNumber;
use Symfony\Component\Validator\Constraints as Assert;

#[UniqueCompanyRegistrationNumber(groups: ['post', 'put'])]
final class CompanyDto
{
    /** @param EmployeeDto[] $employees */
    public function __construct(

        #[Assert\NotBlank(groups: ['post', 'put'])]
        #[Assert\Length(min: 2, max: 120, groups: ['post', 'put'])]
        public readonly string $name,

        #[Assert\NotBlank(groups: ['post', 'put'])]
        #[Assert\Regex('/^\d{14}$/', message: 'Le SIRET doit comporter 14 chiffres.', groups: ['post', 'put'])]
        public readonly string $registrationNumber,

        #[Assert\Count(max: 50, groups: ['post', 'put'])]
        #[Assert\Valid(groups: ['post', 'put'])]
        public readonly array $employees = [],
    ) {
    }
}
