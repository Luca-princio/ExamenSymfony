<?php

namespace App\Entity;

use App\Repository\DemandeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeRepository::class)]
class Demande
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?bool $fauteuil = false;

    #[ORM\Column]
    private ?bool $accompagnant = false;

    #[ORM\Column]
    private ?bool $rampe = false;

    #[ORM\Column(type: 'datetime')]
    private ?\DateTimeInterface $dateHeure = null;

    public function getId(): ?int { return $this->id; }

    public function isFauteuil(): ?bool { return $this->fauteuil; }
    public function setFauteuil(bool $fauteuil): static { $this->fauteuil = $fauteuil; return $this; }

    public function isAccompagnant(): ?bool { return $this->accompagnant; }
    public function setAccompagnant(bool $accompagnant): static { $this->accompagnant = $accompagnant; return $this; }

    public function isRampe(): ?bool { return $this->rampe; }
    public function setRampe(bool $rampe): static { $this->rampe = $rampe; return $this; }

    public function getDateHeure(): ?\DateTimeInterface { return $this->dateHeure; }
    public function setDateHeure(\DateTimeInterface $dateHeure): static { $this->dateHeure = $dateHeure; return $this; }
}
