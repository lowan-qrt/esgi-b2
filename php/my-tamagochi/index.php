<?php

// AUTOLOAD

use Enum\Action;

spl_autoload_register(function ($class) {
    $class = str_replace('\\', DIRECTORY_SEPARATOR, $class);

    $file = __DIR__ . '/classes/' . $class . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// RETROUVER LE CONTEXTE

session_start();

$jeu = Jeu::getInstance();

// soit AFFICHAGE / soit GESTION DES ACTIONS

if (isset($_GET['action'])) {

    $action = Action::get($_GET['action']);
    if ($action === null) {
        header('Location: index.php');
        exit();
    }

    $jeu->fait($action);

    header('Location: index.php');
    exit();
} else {
    require('display.php');
    $jeu->supprimerMessages();
}


// ON SAUVEGARDE LE CONTXTE

$_SESSION['jeu'] = $jeu;