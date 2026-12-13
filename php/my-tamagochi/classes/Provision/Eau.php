<?php

namespace Provision;

class Eau extends Provision {

    public function __construct(array $maladiesPossibles = [])
    {
        $this->impactSoif = -40;
        $this->impactHumeur = -20;
        $this->nom = '💧';
        $this->masculin = false;
        $this->chancePourri = 1;
        parent::__construct($maladiesPossibles);
    }
}