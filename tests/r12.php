<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Tarification;

$cas = [
    [612000, '2027-02-04', '2026-12-18', 184000],
    [1198800, '2027-02-08', '2026-12-18', 360000],
    [861120, '2027-02-08', '2026-12-18', 259000],
    [889200, '2027-02-08', '2026-12-18', 267000],
    [1350000, '2027-07-13', '2026-12-18', 405000],
    [3145000, '2027-03-01', '2026-12-18', 944000],
    [2340000, '2027-03-01', '2027-02-26', 2340000], // moins de 7 jours
    [2340000, '2027-03-05', '2027-02-26', 702000],  // exactement 7 jours
    [500, '2027-03-10', '2027-03-01', 500],          // plafond au net
];
foreach ($cas as [$net, $arrivee, $jour, $attendu]) {
    $recu = Tarification::acompte($net, $arrivee, $jour);
    if ($recu !== $attendu) {
        fwrite(STDERR, "$net Ar, arrivée $arrivee, jour $jour : attendu $attendu, reçu $recu\n");
        exit(1);
    }
}
echo "R12 : 9 acomptes vérifiés.\n";
