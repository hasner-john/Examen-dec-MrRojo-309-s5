<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Tarification;

$cas = [
    [2, 3, 12000],
    [2, 7, 28000],
    [2, 14, 28000],
    [3, 5, 30000],
    [2, 6, 24000],
];
foreach ($cas as [$adultes, $nuits, $attendu]) {
    $recu = Tarification::taxeSejour($adultes, $nuits);
    if ($recu !== $attendu) {
        fwrite(STDERR, "$adultes adultes et $nuits nuits : attendu $attendu Ar, reçu $recu Ar\n");
        exit(1);
    }
}
echo "R11 : 5 montants de taxe vérifiés.\n";
