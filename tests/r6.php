<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Tarification;

$cas = [
    [180000, '2027-02-04', 180000], // jeudi, basse saison
    [180000, '2027-02-05', 216000], // vendredi, basse saison
    [180000, '2027-02-06', 216000], // samedi, basse saison
    [180000, '2027-07-15', 270000], // jeudi, haute saison
    [180000, '2027-07-16', 324000], // vendredi, haute saison
    [1, '2027-07-15', 2],           // 1,5 Ar arrondi à l'entier supérieur
];
foreach ($cas as [$base, $date, $attendu]) {
    $recu = Tarification::prixNuit($base, $date);
    if ($recu !== $attendu) {
        fwrite(STDERR, "$date : attendu $attendu, reçu $recu\n");
        exit(1);
    }
}
echo "R6 : 6 calculs de nuit vérifiés.\n";
