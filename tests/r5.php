<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Tarification;

$cas = [
    '2027-01-05' => 150,
    '2027-01-06' => 100,
    '2027-04-30' => 100,
    '2027-05-01' => 120,
    '2027-07-14' => 120,
    '2027-07-15' => 150,
    '2027-09-15' => 150,
    '2027-09-16' => 120,
    '2027-11-30' => 120,
    '2027-12-01' => 100,
    '2027-12-14' => 100,
    '2027-12-15' => 150,
];
foreach ($cas as $date => $attendu) {
    $recu = Tarification::coefficientSaison($date);
    if ($recu !== $attendu) {
        fwrite(STDERR, "$date : attendu $attendu, reçu $recu\n");
        exit(1);
    }
}
echo "R5 : 12 dates frontières vérifiées.\n";
