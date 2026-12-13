<?php

class Maladie
{
    public function __construct(
        private string $nom,
        private int $coefImpactFaim,
        private int $coefImpactSoif,
        private int $coefImpactHumeur
    ) {}

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getImpactFaim(): int
    {
        return $this->coefImpactFaim;
    }

    public function getImpactSoif(): int
    {
        return $this->coefImpactSoif;
    }

    public function getImpactHumeur(): int
    {
        return $this->coefImpactHumeur;
    }
}
