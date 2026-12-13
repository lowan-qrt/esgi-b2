<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamagotchi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
</head>
<body class="user-select-none">
    <header class="container d-flex flex-wrap align-items-center gap-3 py-3 mb-3 border-bottom">
        <h1 class="h4 mb-0 me-auto">Tamagochi</h1>

        <span class="text-secondary"><strong class="text-body"><?= $jeu->getPoints() ?></strong> point(s)</span>

        <span class="text-secondary">Niveau <strong class="text-body"><?= $jeu->getNiveau() ?></strong> (<?= $jeu->getExperienceDansNiveau() ?>/<?= Jeu::XP_PAR_NIVEAU ?> exp)</span>

        <?php if ($jeu->aAssezDePoints(Enum\Action::CreerAnimal->points())): ?>
            <form class="d-flex gap-2" action="index.php?action=<?= Enum\Action::CreerAnimal->value ?>" method="post">
                <input type="text" class="form-control" name="nom" placeholder="Nom" required>
                <button type="submit" class="btn-solid theme-primary">Créer (<?= Enum\Action::CreerAnimal->points() ?> pt)</button>
            </form>
        <?php endif; ?>

        <?php if ($jeu->aAssezDePoints(Enum\Action::ChercherProvision->points())): ?>
            <a class="btn-solid theme-primary" href="index.php?action=<?= Enum\Action::ChercherProvision->value ?>">Recherche provision (<?= Enum\Action::ChercherProvision->points() ?> pt)</a>
        <?php endif; ?>

        <a class="btn-solid theme-info" href="index.php?action=<?= Enum\Action::Dormir->value ?>">C'est la nuit</a>
        <a class="btn-outline theme-secondary" href="index.php?action=<?= Enum\Action::Reset->value ?>">Reset</a>
    </header>

    <main class="container">
        <?php foreach($jeu->getMessages() as $message): ?>
            <div class="alert theme-info" role="alert"><p><?= $message ?></p></div>
        <?php endforeach; ?>

        <?php include('ui/pharmacie.php'); ?>

        <section class="row row-cols-1 sm:row-cols-2 lg:row-cols-3 g-3 mb-4">
            <h2 class="h4 mb-0">Animaux</h2>

            <?php if (empty($jeu->getAnimaux())): ?>
                <p class="text-secondary">Aucun animal pour l'instant.</p>
            <?php endif; ?>

            <?php foreach ($jeu->getAnimaux() as $id_animal => $animal): ?>
                <article class="col">
                <div class="card h-100 <?= $animal->estVivant() ? '' : 'opacity-50' ?>">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-2">
                        <h2 class="card-title h5 mb-0"><?= $animal->getNom() ?></h2>
                        <?php if ($animal->getMalade()): ?>
                            <span class="badge badge-subtle theme-danger">Malade · <?= $animal->getMaladie()->getNom() ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="text-secondary small mb-3">
                        <?= $animal->getAge() ?> jour(s)<?= $animal->estVivant() ? '' : ' · mort' ?>
                    </p>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between small text-secondary mb-1">
                            <span>Faim</span>
                            <span><?= $animal->getFaim() ?></span>
                        </div>
                        <div class="progress" role="progressbar" aria-valuenow="<?= $animal->getFaim() ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar theme-warning" style="width: <?= $animal->getFaim() ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between small text-secondary mb-1">
                            <span>Soif</span>
                            <span><?= $animal->getSoif() ?></span>
                        </div>
                        <div class="progress" role="progressbar" aria-valuenow="<?= $animal->getSoif() ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar theme-info" style="width: <?= $animal->getSoif() ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between small text-secondary mb-1">
                            <span>Humeur</span>
                            <span><?= $animal->getHumeur() ?></span>
                        </div>
                        <div class="progress" role="progressbar" aria-valuenow="<?= $animal->getHumeur() ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar theme-accent" style="width: <?= $animal->getHumeur() ?>%"></div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between small text-secondary mb-1">
                            <span>Santé</span>
                            <span><?= $animal->getSante() ?></span>
                        </div>
                        <div class="progress" role="progressbar" aria-valuenow="<?= $animal->getSante() ?>" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar theme-success" style="width: <?= $animal->getSante() ?>%"></div>
                        </div>
                    </div>

                    <div>
                        
                        <div>
                            <?php if (! empty($jeu->getProvisions())): ?>
                                <form class="d-flex gap-2 mt-3" action="index.php?action=<?= Enum\Action::NourrirAnimal->value ?>" method="post">
                                    <input type="hidden" name="animal" value="<?=  $id_animal ?>">
                                    <select class="form-control" name="provision">
                                    <?php foreach ($jeu->getProvisions() as $id_provision => $provision): ?>
                                        <option value="<?= $id_provision ?>"><?= $provision->getNom() ?></option>
                                    <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn-solid theme-success">Nourrir (<?= Enum\Action::NourrirAnimal->points() ?> pt)</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <a href="index.php?action=<?= Enum\Action::CaresserAnimal->value ?>&animal=<?= $id_animal ?>" class="btn-outline theme-accent">Caresser (<?= Enum\Action::CaresserAnimal->points() ?> pt)</a>
                            <a href="index.php?action=<?= Enum\Action::SoignerAnimal->value ?>&animal=<?= $id_animal ?>" class="btn-outline theme-danger">Soigner (<?= Enum\Action::SoignerAnimal->points() ?> pt)</a>
                        </div>
                    </div>
                </div>
                </div>
                </article>
            <?php endforeach; ?>
        </section>

        <section class="row row-cols-2 sm:row-cols-3 lg:row-cols-6 g-3 mb-4">
            <?php foreach ($jeu->getProvisions() as $id => $provision): ?>
                <article class="col">
                    <div class="card card-body"><h2 class="h6 mb-0"><?= $provision->getNom() ?></h2></div>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
</body>
</html>
