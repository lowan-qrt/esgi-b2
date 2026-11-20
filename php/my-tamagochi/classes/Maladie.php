<?php

use Animal;

class Maladie
{
    public function __construct(
        private string $nom,
        private int $coefImpactFaim,
        private int $coefImpactSoif,
        private int $coefImpactHumeur
    ) {}

    /**
     * @return string
     */
    public function getNom(): string
    {
        return $this->nom;
    }

    /**
     * @return int
     */
    public function getImpactFaim(): int
    {
        return $this->coefImpactFaim;
    }

    /**
     * @return int
     */
    public function getImpactSoif(): int
    {
        return $this->coefImpactSoif;
    }

    /**
     * @return int
     */
    public function getImpactHumeur(): int
    {
        return $this->coefImpactHumeur;
    }

    /**
     * @param \Animal $animal
     * @return void
     */
    public function affecterMaladie(Animal $animal): void {
        if (!$animal->setMalade(false));
    }
}