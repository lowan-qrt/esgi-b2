<?php

use Enum\Action;
use Provision\Coca;
use Provision\Eau;
use Provision\Hamburger;
use Provision\Pasteque;

class Jeu {

    const NB_POINTS = 3;
    const MAX_ANIMAUX = 6;
    const XP_PAR_ANIMAL = 20;
    const XP_PAR_NIVEAU = 100;
    const NIVEAU_MALADIES = 3;
    const PIECES_PAR_NUIT = 10;
    const PIECES_PAR_DIZAINE = 100;
    const CHANCE_TRESOR = 70;
    const XP_TRESOR = 30;
    const PRIX_MEDICAMENT = 30;
    const PRIX_BOOST = 20;

    private static $instance = null;

    private int $jours;
    private int $points;
    private int $experience = 0;
    private int $pieces = 0;
    private array $animaux;
    private array $provisions;
    private array $messages;
    private array $maladies = [];

    private function __construct() 
    {
        $this->jours = 0;
        $this->points = self::NB_POINTS;
        $this->animaux = [];
        $this->provisions = [];
        $this->messages = [];
        $this->maladies = [
            new Maladie("hyperglycémie", 0, 10, -10),
            new Maladie("cholestérol", 0, 5, -5),
            new Maladie("carie", -5, 0, -15),
            new Maladie("ballonnements", -10, 0, -10),
            new Maladie("indigestion", -15, 0, -10),
            new Maladie("diarrhée", 0, 15, -10),
            new Maladie("parasites", 15, 0, -15),
        ];
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = $_SESSION['jeu'] ?? new self();
        }

        return self::$instance;
    }

    public function getAnimaux()
    {
        return $this->animaux;
    }

    public function getMessages()
    {
        return $this->messages;
    }

    public function getProvisions()
    {
        return $this->provisions;
    }

    public function getPoints()
    {
        return $this->points;
    }

    public function getPieces(): int
    {
        return $this->pieces;
    }

    public function getExperience(): int
    {
        return $this->experience;
    }

    public function getNiveau(): int
    {
        return intdiv($this->experience, self::XP_PAR_NIVEAU) + 1;
    }

    public function getExperienceDansNiveau(): int
    {
        return $this->experience % self::XP_PAR_NIVEAU;
    }

    public function maladiesActives(): bool
    {
        return $this->getNiveau() >= self::NIVEAU_MALADIES;
    }

    public function creerMessage(string $texte)
    {
        $this->messages[] = $texte;
    }

    public function supprimerMessages()
    {
        $this->messages = [];
    }

    private function maladiesParNoms(array $noms): array
    {
        return array_values(array_filter(
            $this->maladies,
            fn(Maladie $maladie) => in_array($maladie->getNom(), $noms, true)
        ));
    }

    public function rechercheProvision()
    {
        $tirage = rand(0, 100);

        $provision = match (true) {
            $tirage <= 30   => new Pasteque($this->maladiesParNoms(['diarrhée', 'ballonnements', 'parasites'])),
            $tirage <= 50   => new Hamburger($this->maladiesParNoms(['cholestérol', 'indigestion', 'ballonnements'])),
            $tirage <= 80   => new Coca($this->maladiesParNoms(['hyperglycémie', 'carie'])),
            $tirage <= 90   => new Eau($this->maladiesParNoms(['parasites'])),
            default         => null,
        };

        if (isset($provision)) {
            $this->provisions[uniqid()] = $provision;
            $this->creerMessage('Incroyable, tu as trouvé ' . $provision->getNomAvecArticle());
            
        } else {
            $this->creerMessage('Pas de bol, loser');
        }
    }

    public function getNbAnimauxVivants(): int
    {
        return count(array_filter($this->animaux, fn(Animal $animal) => $animal->estVivant()));
    }

    public function aDeLaPlace(): bool
    {
        return $this->getNbAnimauxVivants() < self::MAX_ANIMAUX;
    }

    private function nomDeBase(string $nom): string
    {
        return preg_replace('/ \(\d+\)$/', '', $nom);
    }

    public function creerAnimal(string $nom): bool
    {
        if (!$this->aDeLaPlace()) {
            return false;
        }

        // si le nom existe déjà x fois, on ajoute "(x+1)" comme ça pas de doublons visuel
        $base = $this->nomDeBase($nom);
        $nbMemeNom = 0;

        foreach ($this->animaux as $animal) {
            if ($this->nomDeBase($animal->getNom()) === $base) {
                $nbMemeNom++;
            }
        }

        if ($nbMemeNom > 0) {
            $nom = $base . ' (' . ($nbMemeNom + 1) . ')';
        }

        $this->animaux[uniqid()] = new Animal($nom);

        return true;
    }

    // "Rex" devient "Rex Junior" ou "Rex Junior (2)" selon els doublons
    public function creerPetit(string $nomMere): bool
    {
        $base = preg_replace('/( Junior)+$/', '', $this->nomDeBase($nomMere));

        return $this->creerAnimal($base . ' Junior');
    }

    public function nourrirAnimal(string $id_provision, string $id_animal)
    {
        if (isset($this->provisions[$id_provision]) && isset($this->animaux[$id_animal])) {
            $provision = $this->provisions[$id_provision];
            $animal = $this->animaux[$id_animal];

            $animal->consommer($provision, $this->maladiesActives());
            
            unset($this->provisions[$id_provision]);
        }
    }

    public function soignerAnimal(string $id_animal)
    {
        if (isset($this->animaux[$id_animal])) {
            $this->animaux[$id_animal]->soigner();
        }
    }

    public function caresserAnimal(string $id_animal)
    {
        if (isset($this->animaux[$id_animal])) {
            $this->animaux[$id_animal]->caresser();
        }
    }
    

    public function aAssezDePoints(int $nombre): bool
    {
        return $nombre <= $this->points;
    }

    public function consommerPoints(int $nombre)
    {
        $this->points -= $nombre;
    }

    public function gagnerExperience(int $xp)
    {
        $niveauAvant = $this->getNiveau();

        $this->experience += $xp;

        if ($this->getNiveau() > $niveauAvant) {
            $this->creerMessage('Niveau ' . $this->getNiveau() . ' atteint !');

            // bonus à chaque dizaine de niveaux franchie (10, 20, 30...)
            for ($niveau = $niveauAvant + 1; $niveau <= $this->getNiveau(); $niveau++) {
                if ($niveau % 10 == 0) {
                    $this->pieces += self::PIECES_PAR_DIZAINE;
                    $this->creerMessage('Niveau ' . $niveau . ' : bonus de ' . self::PIECES_PAR_DIZAINE . ' pièces !');
                }
            }

            if ($this->getNiveau() == self::NIVEAU_MALADIES) {
                $this->creerMessage('Attention : les provisions peuvent maintenant rendre vos animaux malades.');
            }
        }
    }

    public function chercherTresor(string $id_animal)
    {
        if (!isset($this->animaux[$id_animal]) || !$this->animaux[$id_animal]->estVivant()) {
            return;
        }

        $animal = $this->animaux[$id_animal];

        $animal->fatiguer();

        if (rand(1, 100) <= self::CHANCE_TRESOR) {
            $pieces = rand(10, 40);

            $this->pieces += $pieces;
            $animal->rejouir();

            $this->creerMessage($animal->getNom() . ' a trouvé un trésor : +' . $pieces . ' pièces et +' . self::XP_TRESOR . ' exp !');
            $this->gagnerExperience(self::XP_TRESOR);
        } else {
            $this->creerMessage($animal->getNom() . ' n\'a rien trouvé...');
        }
    }

    public function acheterMedicament(string $id_animal)
    {
        if (!isset($this->animaux[$id_animal])) {
            return;
        }

        $animal = $this->animaux[$id_animal];

        if ($this->pieces < self::PRIX_MEDICAMENT) {
            $this->creerMessage('Pas assez de pièces.');
        } elseif (!$animal->estVivant()) {
            $this->creerMessage($animal->getNom() . ' est mort.');
        } elseif (!$animal->getMalade()) {
            $this->creerMessage($animal->getNom() . ' n\'est pas malade.');
        } else {
            $this->pieces -= self::PRIX_MEDICAMENT;
            $animal->guerir();
            $this->creerMessage($animal->getNom() . ' est guéri !');
        }
    }

    public function acheterBoost(string $caracteristique, string $id_animal)
    {
        if (!isset($this->animaux[$id_animal])) {
            return;
        }

        $animal = $this->animaux[$id_animal];

        if ($this->pieces < self::PRIX_BOOST) {
            $this->creerMessage('Pas assez de pièces.');
        } elseif (!$animal->estVivant()) {
            $this->creerMessage($animal->getNom() . ' est mort.');
        } else {
            $this->pieces -= self::PRIX_BOOST;
            $animal->booster($caracteristique);
            $this->creerMessage('Boost acheté pour ' . $animal->getNom() . '.');
        }
    }

    public function dodo()
    {
        $this->jours++;
        $this->points = self::NB_POINTS;

        $this->pieces += self::PIECES_PAR_NUIT;

        $xp = 0;

        foreach ($this->animaux as $animal) {
            $animal->vieillir();

            if ($animal->estVivant()) {
                $xp += self::XP_PAR_ANIMAL;
            }
        }

        $this->gagnerExperience($xp);
    }

    public function fait(Action $action)
    {
        if ($this->aAssezDePoints($action->points())) {

            switch ($action->value) {

                case Action::Reset->value:
                    unset($_SESSION['jeu']);
                    break;

                case Action::Dormir->value:
                    $this->dodo();
                    break;

                case Action::ChercherProvision->value:
                    $this->rechercheProvision();
                    break;

                case Action::CreerAnimal->value:
                    if (isset($_POST['nom']) && !$this->creerAnimal($_POST['nom'])) {
                        $this->creerMessage('Il y a déjà ' . self::MAX_ANIMAUX . ' animaux vivants.');
                    }
                    break;

                case Action::NourrirAnimal->value:
                    if (isset($_POST['provision'], $_POST['animal'])) {
                        $this->nourrirAnimal($_POST['provision'], $_POST['animal']);
                    }
                    break;

                case Action::SoignerAnimal->value:
                    if (isset($_GET['animal'])) {
                        $this->soignerAnimal($_GET['animal']);
                    }
                    break;

                case Action::ChercherTresor->value:
                    if (isset($_GET['animal'])) {
                        $this->chercherTresor($_GET['animal']);
                    }
                    break;

                case Action::AcheterMedicament->value:
                    if (isset($_POST['animal'])) {
                        $this->acheterMedicament($_POST['animal']);
                    }
                    break;

                case Action::AcheterBoostFaim->value:
                    if (isset($_POST['animal'])) {
                        $this->acheterBoost('faim', $_POST['animal']);
                    }
                    break;

                case Action::AcheterBoostSoif->value:
                    if (isset($_POST['animal'])) {
                        $this->acheterBoost('soif', $_POST['animal']);
                    }
                    break;

                case Action::AcheterBoostHumeur->value:
                    if (isset($_POST['animal'])) {
                        $this->acheterBoost('humeur', $_POST['animal']);
                    }
                    break;

                case Action::AcheterBoostFertilite->value:
                    if (isset($_POST['animal'])) {
                        $this->acheterBoost('fertilite', $_POST['animal']);
                    }
                    break;

                case Action::CaresserAnimal->value:
                    if (isset($_GET['animal'])) {
                        $this->caresserAnimal($_GET['animal']);
                    }
                    break;
            }

            $this->consommerPoints($action->points());
        }
    }
}
