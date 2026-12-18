<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Validation;

$cas = [
    [['arrivee' => '2027-02-10', 'depart' => '2027-02-13', 'adultes' => 2, 'enfants' => 1], 2, ['La capacité du bungalow est dépassée.']],
    [['arrivee' => '2027-02-10', 'depart' => '2027-02-13', 'adultes' => 2, 'enfants' => 4], 4, []],
    [['arrivee' => '2027-02-10', 'depart' => '2027-02-13', 'adultes' => 2, 'enfants' => 5], 4, ['La capacité du bungalow est dépassée.']],
    [['arrivee' => '2027-02-10', 'depart' => '2027-02-13', 'adultes' => 0, 'enfants' => 1], 4, ['Il faut au moins un adulte.']],
    [['arrivee' => '2027-02-10', 'depart' => '2027-03-13', 'adultes' => 2, 'enfants' => 0], 4, ['Un séjour ne peut pas dépasser 30 nuits.']],
    [['arrivee' => '2027-02-10', 'depart' => '2027-03-12', 'adultes' => 2, 'enfants' => 0], 4, []],
];
foreach ($cas as $i => [$demande, $capacite, $attendu]) {
    $recu = Validation::capaciteEtDuree($demande, $capacite);
    if ($recu !== $attendu) {
        fwrite(STDERR, 'Échec R3/R4 cas ' . ($i + 1) . ': ' . json_encode($recu, JSON_UNESCAPED_UNICODE) . PHP_EOL);
        exit(1);
    }
}
echo "R3/R4 : 6 cas vérifiés.\n";
