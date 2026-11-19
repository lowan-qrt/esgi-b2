<?php

class Animal
{
    private $name;
    private $hungry;
    private $thirsty;
    private $health;
    private $mood;

    public function __construct(string $name) {
        $this->name    = $name;
        $this->hungry  = 50;
        $this->thirsty = 50;
        $this->health  = 100;
        $this->mood   = 100;
    }

    public function getName() {
        return $this->name;
    }

    public function getHungry() {
        return $this->hungry;
    }

    public function getThirsty() {
        return $this->hungry;
    }

    public function getHealth() {
        return $this->health;
    }

    public function getMood() {
        return $this->mood;
    }

    public function cure() {

    }

    public function pet() {

    }
}
