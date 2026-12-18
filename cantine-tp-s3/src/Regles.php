<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;


final class Regles
{

    public static function lireDate(string $texte): ?DateTimeImmutable
    {

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }

    /**
     * R2 : dates correctes.
     */
    public static function verifierDates(string $debut, string $fin): ?string
    {
        // a + b : format AAAA-MM-JJ et date qui existe vraiment
        $dateDebut = self::lireDate($debut);
        $dateFin = self::lireDate($fin);

        if ($dateDebut === null || $dateFin === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        if ($dateFin < $dateDebut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        $duree = $dateDebut->diff($dateFin)->days + 1;

        if ($duree > 5) {
            return 'R2 : la durée ne peut pas dépasser 5 jours.';
        }

        return null;
    }

    public static function verifierSaisies(string $client, string $couverts, string $menu, array $codesMenus): ?string
    {
        // Nom : 1 à 40 caractères une fois les espaces du début et de la fin enlevés
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit avoir entre 1 et 40 caractères.';
        }

        // Couverts : uniquement des chiffres (refuse "abc", "12,5", "-3", ""), puis entre 1 et 50
        if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts doit être un entier entre 1 et 50.';
        }

        // Menu : doit exister dans la table menus
        if (!in_array($menu, $codesMenus, true)) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }
}