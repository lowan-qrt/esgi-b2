<?php
$objets = [
    [Enum\Action::AcheterMedicament,  'Médicament',   'Guérit la maladie de l\'animal.', Jeu::PRIX_MEDICAMENT],
    [Enum\Action::AcheterBoostFaim,   'Boost faim',   'Faim à 0.',                       Jeu::PRIX_BOOST],
    [Enum\Action::AcheterBoostSoif,   'Boost soif',   'Soif à 0.',                       Jeu::PRIX_BOOST],
    [Enum\Action::AcheterBoostHumeur, 'Boost humeur', 'Humeur à 100.',                   Jeu::PRIX_BOOST],
    [Enum\Action::AcheterBoostFertilite, 'Boost fertilité', 'Fertilité à 100.',            Jeu::PRIX_BOOST],
];

$vivants = array_filter($jeu->getAnimaux(), fn($animal) => $animal->estVivant());
?>
<h2 class="h5">Pharmacie</h2>
<div class="card">
    <?php if (empty($vivants)): ?>
        <div class="card-body text-secondary">Aucun animal vivant.</div>
    <?php else: ?>
        <form method="post">
            <div class="card-body border-bottom">
                <label class="form-label small mb-1" for="animal-pharmacie">Pour quel animal ?</label>
                <select class="form-select" id="animal-pharmacie" name="animal">
                    <?php foreach ($vivants as $id_animal => $animal): ?>
                        <option value="<?= $id_animal ?>"><?= htmlspecialchars($animal->getNom()) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <ul class="list-group list-group-flush">
                <?php foreach ($objets as [$action, $nom, $description, $prix]): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                        <div>
                            <strong><?= $nom ?></strong><br>
                            <span class="small text-secondary"><?= $description ?></span>
                        </div>
                        <button type="submit" formaction="index.php?action=<?= $action->value ?>" class="btn btn-outline-success btn-sm text-nowrap" <?= $jeu->getPieces() >= $prix ? '' : 'disabled' ?>><?= $prix ?> pièces</button>
                    </li>
                <?php endforeach; ?>
            </ul>
        </form>
    <?php endif; ?>
</div>
