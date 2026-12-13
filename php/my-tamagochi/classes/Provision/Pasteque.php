<?php

namespace Provision;

class Pasteque extends Provision {

    public function __construct()
    {
        $this->impactFaim = -20;
        $this->impactSoif = -30;
        $this->nom = '🍉';
        $this->masculin = false;
        $this->chancePourri = 2;
        parent::__construct([]);
    }
}
