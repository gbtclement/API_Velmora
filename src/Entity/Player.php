<?php

namespace App\Entity;

use App\Repository\PlayerRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PlayerRepository::class)]
#[ORM\Table(name: 'players')]
class Player
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: Types::INTEGER)]
    private ?int $id = null;

    #[ORM\Column(type: Types::STRING, length: 100)]
    private ?string $pseudo = null;

    #[ORM\Column(type: Types::STRING, length: 36, unique: true)]
    private ?string $uuid = null;

    #[ORM\Column(type: Types::STRING, length: 50)]
    private ?string $classe = null;

    #[ORM\Column(name: 'classe_level', type: Types::INTEGER)]
    private ?int $classeLevel = null;

    #[ORM\Column(name: 'classe_exp', type: Types::INTEGER)]
    private ?int $classeExp = null;

    #[ORM\Column(name: 'skills_data', type: Types::JSON)]
    private array $skillsData = [];

    #[ORM\Column(name: 'last_connection', type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $lastConnection = null;

    #[ORM\Column(name: 'created_at', type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $createdAt = null;

    #[ORM\Column(name: 'updated_at', type: Types::DATETIME_MUTABLE)]
    private ?\DateTimeInterface $updatedAt = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPseudo(): ?string
    {
        return $this->pseudo;
    }

    public function setPseudo(string $pseudo): self
    {
        $this->pseudo = $pseudo;
        return $this;
    }

    public function getUuid(): ?string
    {
        return $this->uuid;
    }

    public function setUuid(string $uuid): self
    {
        $this->uuid = $uuid;
        return $this;
    }

    public function getClasse(): ?string
    {
        return $this->classe;
    }

    public function setClasse(string $classe): self
    {
        $this->classe = $classe;
        return $this;
    }

    public function getClasseLevel(): ?int
    {
        return $this->classeLevel;
    }

    public function setClasseLevel(int $classeLevel): self
    {
        $this->classeLevel = $classeLevel;
        return $this;
    }

    public function getClasseExp(): ?int
    {
        return $this->classeExp;
    }

    public function setClasseExp(int $classeExp): self
    {
        $this->classeExp = $classeExp;
        return $this;
    }

    public function getSkillsData(): array
    {
        return $this->skillsData;
    }

    public function setSkillsData(array $skillsData): self
    {
        $this->skillsData = $skillsData;
        return $this;
    }

    public function getLastConnection(): ?\DateTimeInterface
    {
        return $this->lastConnection;
    }

    public function setLastConnection(\DateTimeInterface $lastConnection): self
    {
        $this->lastConnection = $lastConnection;
        return $this;
    }

    public function getCreatedAt(): ?\DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;
        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeInterface
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $this->updatedAt = $updatedAt;
        return $this;
    }
}