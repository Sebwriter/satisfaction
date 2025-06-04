<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\AchievementRepository;
use App\Validator\AtLeastOneNotNull;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: AchievementRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[Assert\AtLeastOneNotNull(fields: ['mentalPoints', 'physical_points'])]
class Achievement
{
    use TimestampableTrait;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'achievements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'achievements')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Category $category = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column(nullable: false)]
    private ?int $mentalPoints = 0;

    #[ORM\Column(nullable: false)]
    private ?int $physicalPoints = 0;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    private ?\DateTimeInterface $effectiveAt = null;

    #[ORM\Column]
    private ?bool $isEffective = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function setCategory(?Category $category): static
    {
        $this->category = $category;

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

    public function getMentalPoints(): ?int
    {
        return $this->mentalPoints;
    }

    public function setMentalPoints(?int $mentalPoints): static
    {
        $this->mentalPoints = $mentalPoints;

        return $this;
    }

    public function getPhysicalPoints(): ?int
    {
        return $this->physicalPoints;
    }

    public function setPhysicalPoints(?int $physicalPoints): static
    {
        $this->physicalPoints = $physicalPoints;

        return $this;
    }

    public function getEffectiveAt(): ?\DateTimeInterface
    {
        return $this->effectiveAt;
    }

    public function setEffectiveAt(\DateTimeInterface $effectiveAt): static
    {
        $this->effectiveAt = $effectiveAt;

        return $this;
    }

    public function isEffective(): ?bool
    {
        return $this->isEffective;
    }

    public function setIsEffective(bool $isEffective): static
    {
        $this->isEffective = $isEffective;

        return $this;
    }
}
