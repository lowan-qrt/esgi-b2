<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe" crossorigin="anonymous">
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js" integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL" crossorigin="anonymous"></script>
    <title>Tamagochi</title>
</head>
<body>
    <header>
        <h1>Tamagochi</h1>
    </header>

    <main>
        <form action="index.php" method="get">
            <label for="createAnimalInput">Créer un animal</label>
            <input type="hidden" name="action" value="createAnimal">
            <input type="text" name="animalName" id="createAnimalInput">
            <button type="submit">Créer</button>
        </form>

        <h2>Mes animaux :</h2>

        <section class="d-flex flex-row gap-4">
            <br>
            <?php if (isset($_SESSION['animals'])) foreach ($_SESSION['animals'] as $animal) { ?>
                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title"><?= $animal->getName() ?></h5>
                        <p class="card-text">- Vie : <?= $animal->getHealth() ?></p>
                        <p class="card-text">- Soif : <?= $animal->getThirsty() ?></p>
                        <p class="card-text">- Humeur : <?= $animal->getMood() ?></p>
                    </div>

                    <button type="button" class="btn-outline theme-danger">Tuer</button>
                </div>
            <?php } ?>
        </section>
    </main>
</body>
</html>