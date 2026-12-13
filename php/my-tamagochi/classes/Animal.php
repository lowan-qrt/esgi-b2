<?php

use Provision\Provision;

class Animal {
    const FATIGUE_TRESOR = 10;
    const HUMEUR_TRESOR = 20;
    const FERTILITE_PAR_NUIT = 5;
    const FERTILITE_SI_MALADE = -10;
    const FERTILITE_NAISSANCE = -30;

    private string $nom;
    private int $faim;
    private int $soif;
    private int $sante;
    private int $humeur;
    private int $fertilite = 50;
    private int $age;
    private bool $vivant;
    private ?Maladie $maladie = null;

    public function __construct(string $nom)
    {
        $this->nom = $nom;
        $this->faim = 50;
        $this->soif = 50;
        $this->humeur = 100;
        $this->sante = 100;
        $this->age = 0;
        $this->vivant = true;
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

    public function getFertilite(): int
    {
        return $this->fertilite;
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
        return $this->maladie !== null;
    }

    public function getMaladie(): ?Maladie
    {
        return $this->maladie;
    }

    public function tomberMalade(Maladie $maladie): void
    {
        $this->maladie = $maladie;
    }

    public function guerir(): void
    {
        $this->maladie = null;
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

    public function fatiguer()
    {
        $this->modifierCaracteristique('faim', self::FATIGUE_TRESOR);
        $this->modifierCaracteristique('soif', self::FATIGUE_TRESOR);
    }

    // faim et soif à 0, humeur et fertilité à 100
    public function booster(string $caracteristique): void
    {
        $this->$caracteristique = in_array($caracteristique, ['faim', 'soif']) ? 0 : 100;
    }

    public function rejouir()
    {
        $this->modifierCaracteristique('humeur', self::HUMEUR_TRESOR);
    }


    public function consommer(Provision $provision, bool $maladiesActives = true): bool
    {
        // chancePourri = nombre de chance sur 10 que la provision soit pourrie
        // (tant que les maladies ne sont pas actives, une provision n'est jamais pourrie)
        $estPourrie = $maladiesActives && rand(1, 10) <= $provision->getChancePourri();

        if ($estPourrie) {
            $maladies = $provision->getMaladiesPossibles();

            if (!$this->getMalade() && !empty($maladies)) {
                $this->tomberMalade($maladies[array_rand($maladies)]);
            }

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
            
            // effets de la maladie (chaque nuit)

            if ($this->maladie !== null) {
                $this->modifierCaracteristique('faim', $this->maladie->getImpactFaim());
                $this->modifierCaracteristique('soif', $this->maladie->getImpactSoif());
                $this->modifierCaracteristique('humeur', $this->maladie->getImpactHumeur());
                $this->modifierCaracteristique('sante', -rand(5, 10));
            }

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

            // la fertilité remonte chaque nuit, sauf si l'animal est malade

            if ($this->vivant) {
                $this->modifierCaracteristique('fertilite', $this->getMalade() ? self::FERTILITE_SI_MALADE : self::FERTILITE_PAR_NUIT);
            }

            if ($this->age > 10 && $this->vivant) {
                // chance de naissance en % = fertilité x 0,4 (50 -> 20 %, 100 -> 40 %)
                if (rand(1, 100) <= $this->fertilite * 0.4) {
                    $jeu = Jeu::getInstance();

                    if ($jeu->creerAnimal($this->nom . ' Junior')) {
                        $this->modifierCaracteristique('fertilite', self::FERTILITE_NAISSANCE);
                        $jeu->creerMessage($this->nom . ' a eu un petit !');
                    }
                }
            }
        }

    }
}


