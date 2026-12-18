<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Tarification;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$cas = [
    ['rakoto@exemple.mg', '2027-02-08', '2027-02-13', 5],
    ['  RAKOTO@EXEMPLE.MG  ', '2027-02-08', '2027-02-13', 5],
    ['faly@exemple.mg', '2027-02-08', '2027-02-13', 8],
    ['inconnu@exemple.mg', '2027-02-08', '2027-02-13', 0],
    ['faly@exemple.mg', '2027-07-16', '2027-07-20', 0], // saison haute
    ['faly@exemple.mg', '2027-07-13', '2027-07-16', 0], // une nuit haute suffit
];
foreach ($cas as [$email, $arrivee, $depart, $attendu]) {
    $recu = Tarification::remiseFidelite($db, $email, $arrivee, $depart, '2026-12-18');
    if ($recu !== $attendu) {
        fwrite(STDERR, "$email, $arrivee : attendu $attendu %, reçu $recu %\n");
        exit(1);
    }
}
echo "R9 : 6 situations de fidélité vérifiées.\n";
