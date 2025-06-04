<?php

namespace App\Entity;

use App\Entity\Traits\TimestampableTrait;
use App\Repository\CategoryRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CategoryRepository::class)]
#[ORM\HasLifecycleCallbacks]
class Category
{
    use TimestampableTrait;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $name = null;

    #[ORM\Column]
    private ?int $suggestedMental = 0;

    #[ORM\Column]
    private ?int $suggestedPhysical = 0;

    /**
     * @var Collection<int, Achievement>
     */
    #[ORM\OneToMany(targetEntity: Achievement::class, mappedBy: 'category')]
    private Collection $achievements;

    #[ORM\ManyToOne(inversedBy: 'categories')]
    #[ORM\JoinColumn(nullable: false)]
    private ?OverCategory $overCategory = null;

    public function __construct()
    {
        $this->achievements = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getSuggestedMental(): ?int
    {
        return $this->suggestedMental;
    }

    public function setSuggestedMental(int $suggestedMental): static
    {
        $this->suggestedMental = $suggestedMental;

        return $this;
    }

    public function getSuggestedPhysical(): ?int
    {
        return $this->suggestedPhysical;
    }

    public function setSuggestedPhysical(int $suggestedPhysical): static
    {
        $this->suggestedPhysical = $suggestedPhysical;

        return $this;
    }

    /**
     * @return Collection<int, Achievement>
     */
    public function getAchievements(): Collection
    {
        return $this->achievements;
    }

    public function addAchievement(Achievement $achievement): static
    {
        if (!$this->achievements->contains($achievement)) {
            $this->achievements->add($achievement);
            $achievement->setCategory($this);
        }

        return $this;
    }

    public function removeAchievement(Achievement $achievement): static
    {
        if ($this->achievements->removeElement($achievement)) {
            // set the owning side to null (unless already changed)
            if ($achievement->getCategory() === $this) {
                $achievement->setCategory(null);
            }
        }

        return $this;
    }

    public function getOverCategory(): ?OverCategory
    {
        return $this->overCategory;
    }

    public function setOverCategory(?OverCategory $overCategory): static
    {
        $this->overCategory = $overCategory;

        return $this;
    }
}
