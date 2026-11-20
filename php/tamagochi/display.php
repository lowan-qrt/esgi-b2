<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tamagotchi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Tamagotchi</h1>

        <span class="points"><strong><?= $jeu->getPoints() ?></strong> point(s)</span>

        <?php if ($jeu->aAssezDePoints(Enum\Action::CreerAnimal->points())): ?>
            <form action="index.php?action=<?= Enum\Action::CreerAnimal->value ?>" method="post">
                <input type="text" name="nom" placeholder="Nom" required>
                <button type="submit">Créer (<?= Enum\Action::CreerAnimal->points() ?> pt)</button>
            </form>
        <?php endif; ?>

        <?php if ($jeu->aAssezDePoints(Enum\Action::ChercherProvision->points())): ?>
            <a class="btn" href="index.php?action=<?= Enum\Action::ChercherProvision->value ?>">Recherche provision (<?= Enum\Action::ChercherProvision->points() ?> pt)</a>
        <?php endif; ?>

        <a class="btn" href="index.php?action=<?= Enum\Action::Dormir->value ?>">C'est la nuit</a>
        <a class="btn btn-secondaire" href="index.php?action=<?= Enum\Action::Reset->value ?>">Reset</a>
    </header>

    <main>

        <?php foreach($jeu->getMessages() as $message): ?>
            <p><?= $message ?></p>
        <?php endforeach; ?>

        <section>
            <?php if (empty($jeu->getAnimaux())): ?>
                <p class="vide">Aucun animal pour l'instant.</p>
            <?php endif; ?>

            <?php foreach ($jeu->getAnimaux() as $id_animal => $animal): ?>
                <article class="carte <?= $animal->estVivant() ? '' : 'mort' ?>">
                    <h2><?= $animal->getNom() ?></h2>
                    <p class="infos">
                        <?= $animal->getAge() ?> jour(s)<?= $animal->estVivant() ? '' : ' · mort' ?>
                    </p>

                    <div class="stat">
                        <div class="stat-label">
                            <span>Faim</span>
                            <span><?= $animal->getFaim() ?></span>
                        </div>
                        <div class="jauge">
                            <div style="width: <?= $animal->getFaim() ?>%"></div>
                        </div>
                    </div>

                    <div class="stat">
                        <div class="stat-label">
                            <span>Soif</span>
                            <span><?= $animal->getSoif() ?></span>
                        </div>
                        <div class="jauge">
                            <div style="width: <?= $animal->getSoif() ?>%"></div>
                        </div>
                    </div>

                    <div class="stat">
                        <div class="stat-label">
                            <span>Humeur</span>
                            <span><?= $animal->getHumeur() ?></span>
                        </div>
                        <div class="jauge">
                            <div style="width: <?= $animal->getHumeur() ?>%"></div>
                        </div>
                    </div>

                    <div class="stat">
                        <div class="stat-label">
                            <span>Santé</span>
                            <span><?= $animal->getSante() ?></span>
                        </div>
                        <div class="jauge">
                            <div style="width: <?= $animal->getSante() ?>%"></div>
                        </div>
                    </div>

                    <div>
                        
                        <div>
                            <?php if (! empty($jeu->getProvisions())): ?>
                                <form action="index.php?action=<?= Enum\Action::NourrirAnimal->value ?>" method="post">
                                    <input type="hidden" name="animal" value="<?=  $id_animal ?>">
                                    <select name="provision">
                                    <?php foreach ($jeu->getProvisions() as $id_provision => $provision): ?>
                                        <option value="<?= $id_provision ?>"><?= $provision->getNom() ?></option>
                                    <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn">Nourrir (<?= Enum\Action::NourrirAnimal->points() ?> pt)</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <div>
                            <a href="index.php?action=<?= Enum\Action::CaresserAnimal->value ?>&animal=<?= $id_animal ?>" class="btn">Caresser (<?= Enum\Action::CaresserAnimal->points() ?> pt)</a>
                            <a href="index.php?action=<?= Enum\Action::SoignerAnimal->value ?>&animal=<?= $id_animal ?>" class="btn">Soigner (<?= Enum\Action::SoignerAnimal->points() ?> pt)</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>

        <section>
            <?php foreach ($jeu->getProvisions() as $id => $provision): ?>
                <article class="carte">
                    <h2><?= $provision->getNom() ?></h2>
                </article>
            <?php endforeach; ?>
        </section>

    </main>
</body>
</html>
