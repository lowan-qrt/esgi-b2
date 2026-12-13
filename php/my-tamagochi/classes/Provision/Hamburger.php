<?php

namespace Provision;

class Hamburger extends Provision {

    public function __construct(array $maladiesPossibles = [])
    {
        $this->impactFaim = -100;
        $this->impactSoif = 30;
        $this->impactSante = -10;
        $this->nom = '🍔';
        $this->chancePourri = 4;
        parent::__construct($maladiesPossibles);
    }
}