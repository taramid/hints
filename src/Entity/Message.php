<?php

namespace App\Entity;

use App\Repository\MessageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: MessageRepository::class)]
class Message
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $who = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $motto = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getWho(): ?string
    {
        return $this->who;
    }

    public function setWho(string $who): static
    {
        $this->who = $who;

        return $this;
    }

    public function getMotto(): ?string
    {
        return $this->motto;
    }

    public function setMotto(string $motto): static
    {
        $this->motto = $motto;

        return $this;
    }
}
