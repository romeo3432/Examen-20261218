<?php

declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use App\Regles;

$codesMenus = ['classique', 'zebu'];

/**
 * Reproduit l'ordre de la route : R1, puis R2.
 * Renvoie null (accepté) ou le message d'erreur.
 */
function verifier(string $client, string $menu, string $couverts, string $debut, string $fin, array $codesMenus): ?string
{
    $erreur = Regles::verifierSaisies($client, $couverts, $menu, $codesMenus);
    if ($erreur !== null) {
        return $erreur;
    }

    return Regles::verifierDates($debut, $fin);
}

// [numéro, client, menu, couverts, début, fin, attendu]
// attendu : 'R1', 'R2' ou null (accepté)
$cas = [
    ['N1-01', '',                      'classique', '20',   '2026-04-10', '2026-04-10', 'R1'],
    ['N1-02', '   ',                   'classique', '20',   '2026-04-10', '2026-04-10', 'R1'],
    ['N1-03', str_repeat('a', 41),     'classique', '20',   '2026-04-10', '2026-04-10', 'R1'],
    ['N1-04', 'Rakoto',                'classique', '0',    '2026-04-10', '2026-04-10', 'R1'],
    ['N1-05', 'Rakoto',                'classique', '51',   '2026-04-10', '2026-04-10', 'R1'],
    ['N1-06', 'Rakoto',                'classique', 'abc',  '2026-04-10', '2026-04-10', 'R1'],
    ['N1-07', 'Rakoto',                'classique', '12,5', '2026-04-10', '2026-04-10', 'R1'],
    ['N1-08', 'Rakoto',                'poulet',    '20',   '2026-04-10', '2026-04-10', 'R1'],
    ['N1-09', 'Rakoto',                'classique', '50',   '2026-04-20', '2026-04-20', null],
    ['N1-10', 'Rakoto',                'classique', '20',   '2026-04-12', '2026-04-11', 'R2'],
    ['N1-11', 'Rakoto',                'classique', '20',   '2026-02-30', '2026-02-30', 'R2'],
    ['N1-12', 'Rakoto',                'classique', '20',   '10/04/2026', '10/04/2026', 'R2'],
    ['N1-13', 'Rakoto',                'classique', '20',   '2026-04-10', '2026-04-15', 'R2'],
    ['N1-14', 'Rakoto',                'classique', '20',   '2026-04-27', '2026-05-01', null],

    // Cas en plus, pour aller plus loin que le sujet
    ['extra-1', str_repeat('a', 40),   'classique', '20',   '2026-04-10', '2026-04-10', null],  // 40 lettres : limite acceptée
    ['extra-2', 'Rakoto',              'classique', '1',    '2026-04-10', '2026-04-10', null],  // 1 couvert : limite acceptée
    ['extra-3', 'Rakoto',              'classique', '-5',   '2026-04-10', '2026-04-10', 'R1'],  // négatif
    ['extra-4', 'Rakoto',              'classique', '',     '2026-04-10', '2026-04-10', 'R1'],  // champ vide
    ['extra-5', 'Rakoto',              'classique', '20',   '2026-04-10', '',           'R2'],  // date de fin vide
    ['extra-6', 'Rakoto',              'classique', '20',   '2026-04-10', '2026-04-14', null],  // 5 jours : limite acceptée
];

$reussis = 0;

foreach ($cas as [$numero, $client, $menu, $couverts, $debut, $fin, $attendu]) {
    $resultat = verifier($client, $menu, $couverts, $debut, $fin, $codesMenus);

    // Un refus doit commencer par le numéro de la règle attendue
    $ok = $attendu === null
        ? $resultat === null
        : ($resultat !== null && str_starts_with($resultat, $attendu));

    if ($ok) {
        $reussis++;
    }

    printf(
        "%s %-8s attendu : %-8s obtenu : %s\n",
        $ok ? 'OK  ' : 'ECHEC',
        $numero,
        $attendu ?? 'Accepté',
        $resultat ?? 'Accepté'
    );
}

printf("\n%d / %d cas réussis\n", $reussis, count($cas));