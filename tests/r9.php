<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Tarification;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$db->exec("INSERT INTO reservation (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) VALUES
 ('1', 'Client test', 'annule@exemple.mg', '2026-01-01', '2026-01-03', 1, 0, 'CONFIRMEE', 100000, 4000, 30000, '2025-12-01'),
 ('1', 'Client test', 'annule@exemple.mg', '2026-02-01', '2026-02-03', 1, 0, 'ANNULEE', 100000, 4000, 30000, '2026-01-01'),
 ('1', 'Client futur', 'futur@exemple.mg', '2027-01-01', '2027-01-03', 1, 0, 'CONFIRMEE', 100000, 4000, 30000, '2026-12-01')");
$cas = [
    ['rakoto@exemple.mg', '2027-02-08', '2027-02-13', 5],
    ['  RAKOTO@EXEMPLE.MG  ', '2027-02-08', '2027-02-13', 5],
    ['faly@exemple.mg', '2027-02-08', '2027-02-13', 8],
    ['inconnu@exemple.mg', '2027-02-08', '2027-02-13', 0],
    ['annule@exemple.mg', '2027-02-08', '2027-02-13', 0],
    ['futur@exemple.mg', '2027-02-08', '2027-02-13', 0],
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
echo "R9 : 8 situations de fidélité vérifiées.\n";
