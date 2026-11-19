<?php
spl_autoload_register(function ($class) {

    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    $filename = __DIR__ . DIRECTORY_SEPARATOR . 'classes' . DIRECTORY_SEPARATOR . $class . '.php';

    if (file_exists($filename)) {
        require $filename;
    }
});

ini_set('display_errors', '1');
error_reporting(E_ALL);

$jeu = Game::getInstance();

$jeu->getAction();

$jeu->displayInterface();
