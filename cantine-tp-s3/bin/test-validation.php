<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/validation.php';

use App\Database;

$pdo = Database::connexion();

$ok = 0; $ko = 0;
function check(string $label, bool $cond): void {
    global $ok, $ko;
    if ($cond) { $ok++; echo "OK  $label\n"; }
    else       { $ko++; echo "KO  $label\n"; }
}

// --- R3 ---
check('N1-15 R3 jour même',   verifierDelai('2026-03-02', '2026-03-02') !== null);
check('N1-16 R3 demain',      verifierDelai('2026-03-02', '2026-03-03') !== null);
check('N1-17 R3 dans 2 jours',verifierDelai('2026-03-02', '2026-03-04') === null);

// --- R4 ---
check('N1-18 110+10=120',     verifierDisponibilite($pdo, '2026-03-11', '2026-03-11', 10) === null);
check('N1-19 110+11=121',     verifierDisponibilite($pdo, '2026-03-11', '2026-03-11', 11) !== null);
check('N1-20 3 jours OK',     verifierDisponibilite($pdo, '2026-03-12', '2026-03-14', 10) === null);
check('N1-21 3 jours dépassé',verifierDisponibilite($pdo, '2026-03-12', '2026-03-14', 11) !== null);
check('N1-22 annulée non comptée', verifierDisponibilite($pdo, '2026-03-10', '2026-03-10', 40) === null);
check('N1-23 recouvre plusieurs',  verifierDisponibilite($pdo, '2026-03-08', '2026-03-12', 11) !== null);
check('N1-24 période vide',        verifierDisponibilite($pdo, '2026-03-20', '2026-03-22', 50) === null);

echo "\n$ok OK, $ko KO\n";