<?php
declare(strict_types=1);

function verifierDelai(string $dateJour, string $dateDebut): ?string
{
    $d = DateTime::createFromFormat('!Y-m-d', $dateDebut);
    $d = DateTime::createFromFormat('!Y-m-d', $dateJour);

    $a   = new DateTime($dateJour);
    $b  = new DateTime($dateDebut);

    $ecart = (int) $a->diff($b)->format('%r%a');

    if ($ecart < 2) {
        return "R3 : erreur de saisi, ecart de jours < 2";
    }                   
    return null;
}

function verifierDisponibilite(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
{
    $jour = new DateTime($dateDebut);
    $fin  = new DateTime($dateFin);

    $sql = "SELECT COALESCE(SUM(couverts), 0)
            FROM reservations
            WHERE statut = 'confirmee'
              AND date_debut <= :jour
              AND date_fin   >= :jour";

    $stmt = $pdo->prepare($sql);

    while ($jour <= $fin) {
        $jourStr = $jour->format('Y-m-d');

        $stmt->execute([':jour' => $jourStr]);
        $deja = (int) $stmt->fetchColumn();

        if ($deja + $couverts > 120) {
            return "R4 : capacité dépassée le $jourStr "
                 . "($deja déjà réservés + $couverts demandés = "
                 . ($deja + $couverts) . " > 120).";
        }

        $jour->modify('+1 day');
    }

    return null;
}