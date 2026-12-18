<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Tarification;

$cas = [
    ['2027-12-24', '2027-12-27', 5], // nuit de Noël
    ['2027-12-23', '2027-12-24', 3], // la nuit du 23 est déjà en haute saison
    ['2027-12-31', '2028-01-02', 5],
    ['2028-01-01', '2028-01-02', 5],
    ['2027-07-14', '2027-07-16', 3], // la haute saison n'est pas la nuit d'arrivée
    ['2027-07-13', '2027-07-15', 1], // le 15 est le jour de départ, donc pas une nuit
    ['2027-09-15', '2027-09-16', 3],
    ['2027-09-16', '2027-09-17', 1],
    ['2027-12-20', '2027-12-23', 3], // haute saison, mais pas encore le seuil de Noël
];
foreach ($cas as [$arrivee, $depart, $attendu]) {
    $recu = Tarification::nuitsMinimum($arrivee, $depart);
    if ($recu !== $attendu) {
        fwrite(STDERR, "$arrivee → $depart : attendu $attendu, reçu $recu\n");
        exit(1);
    }
}
echo "R7 : 9 périodes vérifiées.\n";
