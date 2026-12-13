<?php

namespace Enum;

enum Action:string {
    case NourrirAnimal  = 'nourrir-animal';
    case SoignerAnimal  = 'soigner-animal';
    case CaresserAnimal = 'caresser-animal';
    case CreerAnimal    = 'creer-animal';
    case ChercherProvision = 'chercher-provision';
    case ChercherTresor = 'chercher-tresor';
    case AcheterMedicament = 'acheter-medicament';
    case AcheterBoostFaim = 'acheter-boost-faim';
    case AcheterBoostSoif = 'acheter-boost-soif';
    case AcheterBoostHumeur = 'acheter-boost-humeur';
    case AcheterBoostFertilite = 'acheter-boost-fertilite';
    case Dormir         = 'dormir';
    case Reset          = 'reset';

    public function points()
    {
        return self::getPoints($this);
    }
    public static function getPoints(self $action)
    {
        return match ($action) {
            self::NourrirAnimal     => 1,
            self::SoignerAnimal     => 3,
            self::CaresserAnimal    => 2,
            self::CreerAnimal       => 1,
            self::ChercherProvision => 1,
            self::ChercherTresor    => 2,
            default                 => 0,
        };
    }

    public static function get(string $nom)
    {
        foreach (self::cases() as $case) {
            if ($case->value == $nom) {
                return $case;
            }
        }
    }
}