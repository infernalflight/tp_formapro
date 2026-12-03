<?php

namespace App\Entity;


use App\Enum\SessionStatus;
use App\Repository\TrainingSessionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: TrainingSessionRepository::class)]
#[ORM\UniqueConstraint(columns: ['title', 'starts_at'])]
class TrainingSession
{
    public function __construct()
    {
        $this->companies = new ArrayCollection();
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['session:read', 'company:read', 'category:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Groups(['session:read', 'company:read', 'category:read'])]
    private string $title = '';

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['session:read', 'category:read'])]
    private ?string $description = null;

    #[ORM\Column]
    #[Groups(['session:read', 'category:read'])]
    private ?\DateTimeImmutable $startsAt = null;

    /** Nombre total de places (participants) */
    #[ORM\Column]
    #[Groups(['session:read', 'category:read'])]
    private int $capacity = 12;

    #[ORM\Column(enumType: SessionStatus::class)]
    #[Groups(['session:read', 'category:read'])]
    private SessionStatus $status = SessionStatus::Draft;

    #[ORM\ManyToOne(inversedBy: 'sessions')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['session:read'])]
    private ?Category $category = null;

    /** @var Collection<int, Company> */
    #[ORM\ManyToMany(targetEntity: Company::class, inversedBy: 'sessions')]
    #[ORM\JoinTable(name: 'session_company')]
    #[Groups(['session:read'])]
    private Collection $companies;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): static
    {
        $this->title = $title;
        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;
        return $this;
    }

    public function getStartsAt(): ?\DateTimeImmutable
    {
        return $this->startsAt;
    }

    public function setStartsAt(\DateTimeImmutable $startsAt): static
    {
        $this->startsAt = $startsAt;
        return $this;
    }

    public function getCapacity(): int
    {
        return $this->capacity;
    }

    public function setCapacity(int $capacity): static
    {
        $this->capacity = $capacity;
        return $this;
    }

    public function getStatus(): ?SessionStatus
    {
        return $this->status;
    }

    public function setStatus(SessionStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(Category $category): static
    {
        $this->category = $category;
        return $this;
    }

    /** @return Collection<int, Company> */
    public function getCompanies(): Collection
    {
        return $this->companies;
    }

    public function hasCompany(Company $company): bool
    {
        return $this->companies->contains($company);
    }

    public function addCompany(Company $company): static
    {
        if (!$this->companies->contains($company)) {
            $this->companies->add($company);
        }
        return $this;
    }

    public function removeCompany(Company $company): static
    {
        $this->companies->removeElement($company);
        return $this;
    }

    #[Groups(['session:read'])]
    public function getSeatsTaken(): int
    {
        $total = 0;
        foreach ($this->companies as $company) {
            $total += $company->getEmployees()->count();
        }
        return $total;
    }

    #[Groups(['session:read'])]
    public function getSeatsLeft(): int
    {
        return max(0, $this->capacity - $this->getSeatsTaken());
    }
}
