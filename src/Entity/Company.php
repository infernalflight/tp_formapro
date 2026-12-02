<?php
namespace App\Entity;

use App\Repository\CompanyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: CompanyRepository::class)]
class Company
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['company:read', 'session:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 120)]
    #[Groups(['company:read', 'session:read'])]
    private string $name = '';

    /** SIRET (14 chiffres) */
    #[ORM\Column(length: 14, unique: true)]
    #[Groups(['company:read'])]
    private string $registrationNumber = '';


    /** @var Collection<int, Employee> */
    #[ORM\OneToMany(targetEntity: Employee::class, mappedBy: 'company', cascade: ['persist', 'remove'], orphanRemoval: true, fetch: 'EAGER')]
    #[Groups(['company:read',  'session:read'])]
    private Collection $employees;

    /** @var Collection<int, TrainingSession> */
    #[ORM\ManyToMany(targetEntity: TrainingSession::class, mappedBy: 'companies')]
    #[Groups(['company:read'])]
    private Collection $sessions;

    public function __construct()
    {
        $this->employees = new ArrayCollection();
        $this->sessions = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getName(): string { return $this->name; }
    public function setName(string $name): static { $this->name = $name; return $this; }

    public function getRegistrationNumber(): string { return $this->registrationNumber; }
    public function setRegistrationNumber(string $registrationNumber): static { $this->registrationNumber = $registrationNumber; return $this; }

    /** @return Collection<int, Employee> */
    public function getEmployees(): Collection { return $this->employees; }

    public function addEmployee(Employee $employee): static
    {
        if (!$this->employees->contains($employee)) {
            $this->employees->add($employee);
            $employee->setCompany($this);
        }
        return $this;
    }

    public function removeEmployee(Employee $employee): static
    {
        $this->employees->removeElement($employee); // orphanRemoval => DELETE
        return $this;
    }

    /** @return Collection<int, TrainingSession> */
    public function getSessions(): Collection { return $this->sessions; }
}
