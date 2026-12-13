<?php

use Provision\Provision;

class Animal {
    private string $nom;
    private int $faim;
    private int $soif;
    private int $sante;
    private int $humeur;
    private int $age;
    private bool $vivant;
    private bool $malade;

    public function __construct(string $nom)
    {
        $this->nom = $nom;
        $this->faim = 50;
        $this->soif = 50;
        $this->humeur = 100;
        $this->sante = 100;
        $this->age = 0;
        $this->vivant = true;
        $this->malade = false;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getFaim(): int
    {
        return $this->faim;
    }

    public function getSoif(): int
    {
        return $this->soif;
    }

    public function getHumeur(): int
    {
        return $this->humeur;
    }

    public function getSante(): int
    {
        return $this->sante;
    }

    public function getAge(): int
    {
        return $this->age;
    }

    public function estVivant(): bool
    {
        return $this->vivant;
    }

    public function getMalade(): bool
    {
        return $this->malade;
    }

    public function setMalade(bool $malade): void
    {
        $this->malade = $malade;
    }

    private function modifierCaracteristique(string $caracteristique, int $impact)
    {
        $this->$caracteristique += $impact;
        $this->$caracteristique = min($this->$caracteristique, 100);
        $this->$caracteristique = max($this->$caracteristique, 0);
    }

    public function soigner()
    {
        $this->modifierCaracteristique('sante', rand(20, 100));
    }

    public function caresser()
    {
        $this->modifierCaracteristique('humeur', rand(0, 30));
    }


    public function consommer(Provision $provision): bool
    {
        // chancePourri = nombre de chances sur 10 que la provision soit pourrie
        $estPourrie = rand(1, 10) <= $provision->getChancePourri();

        if ($estPourrie) {
            $this->setMalade(true);

            return true;
        }

        $this->modifierCaracteristique('faim', $provision->getImpactFaim());
        $this->modifierCaracteristique('soif', $provision->getImpactSoif());
        $this->modifierCaracteristique('humeur', $provision->getImpactHumeur());
        $this->modifierCaracteristique('sante', $provision->getImpactSante());

        return false;
    }

    public function vieillir()
    {
        if ($this->vivant) {

            $this->age++;

            // modifications faim, soif, humeur

            $this->modifierCaracteristique('faim', rand(5, 15));
            $this->modifierCaracteristique('soif', rand(5, 15));
            $this->modifierCaracteristique('humeur', rand(-80, 80));
            
            // mesure impact santé

            
            if ($this->faim == 100) {
                $this->modifierCaracteristique('sante', rand(-30, -10));
            }

            if ($this->soif == 100) {
                $this->modifierCaracteristique('sante', rand(-30, -10));
            }

            if ($this->humeur == 0) {
                $this->modifierCaracteristique('sante', rand(-20, 0));
            }

            // toujours vivant ?

            if ($this->sante == 0) {
                $this->vivant = false;
            }

            // il a 10 jours ?

            if ($this->age > 10 && $this->vivant) {
                if (rand(1, 5) == 5) {
                    $jeu = Jeu::getInstance();

                    $jeu->creerAnimal($this->nom . ' Junior');
                }
            }
        }

    }
}


