<?php

namespace Provision;

class Coca extends Provision {

    public function __construct(array $maladiesPossibles = [])
    {
        $this->impactSoif = -10;
        $this->impactHumeur = 30;
        $this->nom = '🥤';
        $this->chancePourri = 1;
        parent::__construct($maladiesPossibles);
    }
}