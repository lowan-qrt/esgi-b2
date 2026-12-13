<?php

namespace Provision;

abstract class Provision {
    protected int $impactFaim = 0;
    protected int $impactSoif = 0;
    protected int $impactSante = 0;
    protected int $impactHumeur = 0;
    protected string $nom;
    protected bool $masculin = true;
    protected float $chancePourri;

    public function __construct(protected array $maladiesPossibles = [])
    {

    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getNomAvecArticle(): string
    {
        return ($this->masculin ? 'un ' : 'une ') . $this->nom;
    }

    public function getImpactFaim()
    {
        return $this->impactFaim;
    }

    public function getImpactSoif()
    {
        return $this->impactSoif;
    }

    public function getImpactSante()
    {
        return $this->impactSante;
    }

    public function getImpactHumeur()
    {
        return $this->impactHumeur;
    }

    public function getChancePourri(): float
    {
        return $this->chancePourri;
    }

    public function getMaladiesPossibles(): array
    {
        return $this->maladiesPossibles;
    }
}