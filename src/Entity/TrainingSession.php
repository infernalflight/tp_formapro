<?php

namespace App\Entity;


use App\Enum\SessionStatus;
use App\Repository\TrainingSessionRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

#[ORM\Entity(repositoryClass: TrainingSessionRepository::class)]
#[ORM\UniqueConstraint(columns: ['title', 'starts_at'])]
class TrainingSession
{


    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['session:read', 'company:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 150)]
    #[Groups(['session:read', 'company:read'])]
    private string $title = '';

    #[ORM\Column(type: 'text', nullable: true)]
    #[Groups(['session:read'])]
    private ?string $description = null;

    #[ORM\Column]
    #[Groups(['session:read'])]
    private ?\DateTimeImmutable $startsAt = null;

    /** Nombre total de places (participants) */
    #[ORM\Column]
    #[Groups(['session:read'])]
    private int $capacity = 12;

    #[ORM\Column(enumType: SessionStatus::class)]
    private SessionStatus $status = SessionStatus::Draft;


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


}
