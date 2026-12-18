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
}