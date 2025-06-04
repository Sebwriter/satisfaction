<?php
namespace App\Entity\Traits;

use Doctrine\ORM\Mapping as ORM;
use DateTimeImmutable;

trait TimestampableTrait
{
#[ORM\Column(type: 'datetime_immutable')]
private ?DateTimeImmutable $createdAt = null;

#[ORM\Column(type: 'datetime_immutable')]
private ?DateTimeImmutable $updatedAt = null;

public function getCreatedAt(): ?DateTimeImmutable
{
return $this->createdAt;
}

public function setCreatedAt(DateTimeImmutable $createdAt): self
{
$this->createdAt = $createdAt;
return $this;
}

public function getUpdatedAt(): ?DateTimeImmutable
{
return $this->updatedAt;
}

public function setUpdatedAt(DateTimeImmutable $updatedAt): self
{
$this->updatedAt = $updatedAt;
return $this;
}

#[ORM\PrePersist]
public function onPrePersist(): void
{
$now = new DateTimeImmutable();
$this->createdAt = $now;
$this->updatedAt = $now;
}

#[ORM\PreUpdate]
public function onPreUpdate(): void
{
$this->updatedAt = new DateTimeImmutable();
}
}
