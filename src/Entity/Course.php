<?php

namespace App\Entity;

use App\Repository\CourseRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CourseRepository::class)]
class Course
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $chauffeur = null;

    #[ORM\Column(length: 50)]
    private ?string $statut = 'En attente';

    #[ORM\ManyToOne(targetEntity: Demande::class)]
    #[ORM\JoinColumn(nullable: false)]
    private ?Demande $demande = null;

    public function getId(): ?int { return $this->id; }

    public function getChauffeur(): ?string { return $this->chauffeur; }
    public function setChauffeur(string $chauffeur): static { $this->chauffeur = $chauffeur; return $this; }

    public function getStatut(): ?string { return $this->statut; }
    public function setStatut(string $statut): static { $this->statut = $statut; return $this; }

    public function getDemande(): ?Demande { return $this->demande; }
    public function setDemande(?Demande $demande): static { $this->demande = $demande; return $this; }
}
