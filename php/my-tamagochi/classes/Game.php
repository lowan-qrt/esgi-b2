<?php

class Game
{
    private const MAX_DAILY_POINTS = 3;

    private static ?Game $instance = null;
    private $points;
    private $animals;
    private $provisions;

    private function __construct() {
        session_start();

        $this->points     = $_SESSION['points'] ?? self::MAX_DAILY_POINTS;
        $this->animals    = $_SESSION['animals'] ?? [];
        $this->provisions = $_SESSION['provisions'] ?? [];
    }

    public static function getInstance(): Game {
        if (Game::$instance === null) {
            Game::$instance = new Game();
        }

        return Game::$instance;
    }

    public function displayInterface() {
        require 'display.php';
    }

    private function saveInSession() {
        $_SESSION['points'] = $this->points;
        $_SESSION['animals'] = $this->animals;
        $_SESSION['provisions'] = $this->provisions;
    }

    public function getAction() {
        if ($this->points >= 0) {
            $action = $_GET['action'] ?? null;

            switch ($action) {
                case 'createAnimal':
                    if (isset($_GET['animalName']) && !empty(trim($_GET['animalName']))) {
                        $name = $_GET['animalName'];
                        $this->animals[] = new Animal($name);
                    }
                    break;

                case 'feedAnimal':
                    break;

                default:
                    break;
            }

            $this->saveInSession();
        }
    }
}