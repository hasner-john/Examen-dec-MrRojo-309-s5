<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Tarification;

$cas = [1 => 0, 6 => 0, 7 => 10, 13 => 10, 14 => 15, 30 => 15];
foreach ($cas as $nuits => $attendu) {
    $recu = Tarification::remiseLongueDuree($nuits);
    if ($recu !== $attendu) {
        fwrite(STDERR, "$nuits nuits : attendu $attendu %, reçu $recu %\n");
        exit(1);
    }
}
echo "R8 : 6 durées vérifiées.\n";
