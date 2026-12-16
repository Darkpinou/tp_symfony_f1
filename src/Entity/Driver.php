<?php

namespace App\Entity;

use App\Repository\DriverRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
//ajout des use pour les enums
use App\Enum\DriverRole;
use App\Enum\DriverStatus;

#[ORM\Entity(repositoryClass: DriverRepository::class)]
class Driver
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Assert\Length(min: 3, max: 50)]
    private ?string $firstName = null;

    #[ORM\Column(length: 150)]
    #[Assert\Length(min: 3, max: 150)]
    private ?string $lastName = null;

    #[ORM\Column(options: ['default' => 12])]
    private int $licensePoints = 12;


    #[ORM\Column(length: 20, enumType: DriverRole::class)]
    private ?DriverRole $role = null;

    #[ORM\Column(length: 20, enumType: DriverStatus::class)]
    private DriverStatus $status = DriverStatus::Active;

    #[ORM\Column]
    private ?\DateTimeImmutable $startedAt = null;

    #[ORM\ManyToOne(inversedBy: 'drivers')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Team $team = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): static
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getLicensePoints(): ?int
    {
        return $this->licensePoints;
    }

    public function setLicensePoints(int $licensePoints): static
    {
        $this->licensePoints = $licensePoints;

        return $this;
    }

    public function getStartedAt(): ?\DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function setStartedAt(\DateTimeImmutable $startedAt): static
    {
        $this->startedAt = $startedAt;

        return $this;
    }

    public function getTeam(): ?Team
    {
        return $this->team;
    }

    public function setTeam(?Team $team): static
    {
        $this->team = $team;

        return $this;
    }
    
    //méthodes pour les enums
    public function getRole(): ?DriverRole { return $this->role; }
    public function setRole(DriverRole $role): static { $this->role = $role; return $this; }
    public function getStatus(): DriverStatus { return $this->status; }
    public function setStatus(DriverStatus $status): static { $this->status = $status; return $this; }
}
