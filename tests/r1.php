<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Validation;

$cas = [
    [['arrivee' => '2027-02-10', 'depart' => '2027-02-13'], '2026-12-18', []],
    [['arrivee' => '2027-02-30', 'depart' => '2027-03-04'], '2026-12-18', ['Les dates doivent être de vraies dates au format AAAA-MM-JJ.']],
    [['arrivee' => '2026-12-10', 'depart' => '2026-12-12'], '2026-12-18', ['La date d’arrivée ne peut pas être dans le passé.']],
    [['arrivee' => '2027-02-10', 'depart' => '2027-02-10'], '2026-12-18', ['Le départ doit être après l’arrivée.']],
];

foreach ($cas as $i => [$demande, $jour, $attendu]) {
    $recu = Validation::dates($demande, $jour);
    if ($recu !== $attendu) {
        fwrite(STDERR, 'Échec R1 cas ' . ($i + 1) . ': ' . json_encode($recu, JSON_UNESCAPED_UNICODE) . PHP_EOL);
        exit(1);
    }
}

echo "R1 : 4 cas vérifiés.\n";
