<?php
use Enum\Action;

$peutCreer     = $jeu->aAssezDePoints(Action::CreerAnimal->points()) && $jeu->aDeLaPlace();
$peutChercher  = $jeu->aAssezDePoints(Action::ChercherProvision->points());
$peutNourrir   = $jeu->aAssezDePoints(Action::NourrirAnimal->points());
$peutCaresser  = $jeu->aAssezDePoints(Action::CaresserAnimal->points());
$peutSoigner   = $jeu->aAssezDePoints(Action::SoignerAnimal->points());
$peutTresor    = $jeu->aAssezDePoints(Action::ChercherTresor->points());
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tamagotchi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body class="bg-light">

    <nav class="navbar bg-white border-bottom mb-3">
        <div class="container-fluid justify-content-start gap-3">
            <span class="navbar-brand mb-0 h1">Tamagotchi</span>

            <span class="badge text-bg-primary fs-6"><?= $jeu->getPoints() ?> point(s)</span>
            <span class="badge text-bg-warning fs-6"><?= $jeu->getPieces() ?> pièce(s)</span>
            <span class="badge text-bg-secondary fs-6">Niveau <?= $jeu->getNiveau() ?> (<?= $jeu->getExperienceDansNiveau() ?>/<?= Jeu::XP_PAR_NIVEAU ?> exp)</span>

            <div class="d-flex gap-2 ms-auto">
            <?php if ($peutCreer): ?>
                <form class="d-flex gap-2" action="index.php?action=<?= Action::CreerAnimal->value ?>" method="post">
                    <input type="text" class="form-control" name="nom" placeholder="Nom de l'animal" required>
                    <button type="submit" class="btn btn-primary text-nowrap">Créer (<?= Action::CreerAnimal->points() ?> pt)</button>
                </form>
            <?php endif; ?>

            <?php if ($peutChercher): ?>
                <a class="btn btn-outline-primary" href="index.php?action=<?= Action::ChercherProvision->value ?>">Chercher une provision (<?= Action::ChercherProvision->points() ?> pt)</a>
            <?php endif; ?>
            <a class="btn btn-dark" href="index.php?action=<?= Action::Dormir->value ?>">C'est la nuit</a>
            <a class="btn btn-outline-danger" href="index.php?action=<?= Action::Reset->value ?>">Reset</a>
            </div>
        </div>
    </nav>

    <div class="container-fluid">

        <?php foreach ($jeu->getMessages() as $message): ?>
            <div class="alert alert-info py-2"><?= htmlspecialchars($message) ?></div>
        <?php endforeach; ?>

        <div class="row">

            <!-- Animaux -->
            <div class="col-9">
                <h2 class="h5">Animaux (<?= $jeu->getNbAnimauxVivants() ?>/<?= Jeu::MAX_ANIMAUX ?>)</h2>

                <?php if (empty($jeu->getAnimaux())): ?>
                    <p class="text-secondary">Aucun animal pour l'instant.</p>
                <?php endif; ?>

                <div class="row row-cols-3 g-3">
                    <?php foreach ($jeu->getAnimaux() as $id_animal => $animal): ?>
                        <div class="col">
                            <div class="card h-100 <?= $animal->estVivant() ? '' : 'opacity-50' ?>">
                                <div class="card-body">

                                    <div class="d-flex align-items-center gap-2">
                                        <h3 class="h5 mb-0"><?= htmlspecialchars($animal->getNom()) ?></h3>
                                        <?php if ($animal->getMalade()): ?>
                                            <span class="badge text-bg-danger">Malade · <?= $animal->getMaladie()->getNom() ?></span>
                                        <?php endif; ?>
                                        <?php if (!$animal->estVivant()): ?>
                                            <span class="badge text-bg-dark">Mort</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-secondary small"><?= $animal->getAge() ?> jour(s)</p>

                                    <?php
                                    $stats = [
                                        ['Faim', $animal->getFaim(), 'warning'],
                                        ['Soif', $animal->getSoif(), 'info'],
                                        ['Humeur', $animal->getHumeur(), 'primary'],
                                        ['Santé', $animal->getSante(), 'success'],
                                        ['Fertilité', $animal->getFertilite(), 'secondary'],
                                    ];
                                    ?>
                                    <?php foreach ($stats as [$libelle, $valeur, $couleur]): ?>
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="small" style="width: 70px"><?= $libelle ?></span>
                                            <div class="progress flex-grow-1" style="height: 10px">
                                                <div class="progress-bar bg-<?= $couleur ?>" style="width: <?= $valeur ?>%"></div>
                                            </div>
                                            <span class="small text-end" style="width: 30px"><?= $valeur ?></span>
                                        </div>
                                    <?php endforeach; ?>

                                </div>

                                <?php if ($animal->estVivant()): ?>
                                    <div class="card-footer bg-white">
                                        <?php if (!empty($jeu->getProvisions())): ?>
                                            <form class="d-flex gap-2 mb-2" action="index.php?action=<?= Action::NourrirAnimal->value ?>" method="post">
                                                <input type="hidden" name="animal" value="<?= $id_animal ?>">
                                                <select class="form-select" name="provision">
                                                    <?php foreach ($jeu->getProvisions() as $id_provision => $provision): ?>
                                                        <option value="<?= $id_provision ?>"><?= $provision->getNom() ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <button type="submit" class="btn btn-success text-nowrap" <?= $peutNourrir ? '' : 'disabled' ?>>Nourrir (<?= Action::NourrirAnimal->points() ?> pt)</button>
                                            </form>
                                        <?php endif; ?>

                                        <div class="d-flex flex-wrap gap-1">
                                            <a class="btn btn-outline-primary btn-sm text-nowrap <?= $peutCaresser ? '' : 'disabled' ?>" href="index.php?action=<?= Action::CaresserAnimal->value ?>&animal=<?= $id_animal ?>">Caresser (<?= Action::CaresserAnimal->points() ?> pt)</a>
                                            <a class="btn btn-outline-danger btn-sm text-nowrap <?= $peutSoigner ? '' : 'disabled' ?>" href="index.php?action=<?= Action::SoignerAnimal->value ?>&animal=<?= $id_animal ?>">Soigner (<?= Action::SoignerAnimal->points() ?> pt)</a>
                                            <a class="btn btn-outline-warning btn-sm text-nowrap <?= $peutTresor ? '' : 'disabled' ?>" href="index.php?action=<?= Action::ChercherTresor->value ?>&animal=<?= $id_animal ?>">Trésor (<?= Action::ChercherTresor->points() ?> pt)</a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Colonne de droite -->
            <div class="col-3">
                <h2 class="h5">Provisions</h2>
                <div class="card mb-3">
                    <div class="card-body fs-2">
                        <?php if (empty($jeu->getProvisions())): ?>
                            <span class="fs-6 text-secondary">Aucune provision.</span>
                        <?php endif; ?>
                        <?php foreach ($jeu->getProvisions() as $provision): ?>
                            <?= $provision->getNom() ?>
                        <?php endforeach; ?>
                    </div>
                </div>

                <?php include('ui/pharmacie.php'); ?>
            </div>

        </div>
    </div>

</body>
</html>
