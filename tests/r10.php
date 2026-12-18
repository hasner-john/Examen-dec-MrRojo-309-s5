<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Tarification;

$cas = [
    [10, 8, ['type' => 'longue durée', 'pourcentage' => 10]],
    [0, 8, ['type' => 'fidélité', 'pourcentage' => 8]],
    [5, 0, ['type' => 'longue durée', 'pourcentage' => 5]],
    [10, 10, ['type' => 'longue durée', 'pourcentage' => 10]],
    [0, 0, ['type' => 'aucune', 'pourcentage' => 0]],
];
foreach ($cas as [$duree, $fidelite, $attendu]) {
    if (Tarification::choisirRemise($duree, $fidelite) !== $attendu) {
        fwrite(STDERR, "Mauvais choix pour durée $duree %, fidélité $fidelite %.\n");
        exit(1);
    }
}
$montants = [
    [1332000, 10, 133200],
    [936000, 8, 74880],
    [10, 5, 1], // 0,5 ariary arrondi vers le haut
];
foreach ($montants as [$sousTotal, $pourcentage, $attendu]) {
    if (Tarification::montantRemise($sousTotal, $pourcentage) !== $attendu) {
        fwrite(STDERR, "Mauvais arrondi pour $sousTotal Ar à $pourcentage %.\n");
        exit(1);
    }
}
echo "R10 : 5 choix de remise et 3 arrondis vérifiés.\n";
