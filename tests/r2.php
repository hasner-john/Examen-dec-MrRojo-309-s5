<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;

$db = Base::enMemoire();
$db->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Ylang', 2, 120000), (2, 'Vanille', 4, 180000)");
$db->exec("INSERT INTO reservation (id, id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) VALUES
 (10, 1, 'Rasoa Miora', 'rasoa@exemple.mg', '2027-01-14', '2027-01-16', 2, 0, 'CONFIRMEE', 264000, 8000, 80000, '2026-12-05'),
 (11, 1, 'Client', 'client@exemple.mg', '2027-01-20', '2027-01-22', 2, 0, 'ANNULEE', 0, 0, 0, '2026-12-05')");
$db->exec("INSERT INTO fermeture (id_bungalow, debut, fin, motif) VALUES (2, '2027-03-01', '2027-03-08', 'Travaux')");

$cas = [
    ['2027-01-10', '2027-01-14', true],  // arrivée le jour d'un départ
    ['2027-01-13', '2027-01-15', false], // une nuit commune
    ['2027-01-16', '2027-01-18', true],  // départ et arrivée le même jour
    ['2027-01-20', '2027-01-22', true],  // réservation annulée ignorée
];
foreach ($cas as $i => [$arrivee, $depart, $attendu]) {
    $recu = Disponibilite::estLibre($db, 1, $arrivee, $depart);
    if ($recu !== $attendu) {
        fwrite(STDERR, 'Échec R2 cas ' . ($i + 1) . PHP_EOL);
        exit(1);
    }
}
if (!Disponibilite::estLibre($db, 1, '2027-01-14', '2027-01-16', 10)) {
    fwrite(STDERR, "La réservation indiquée n'a pas été ignorée.\n");
    exit(1);
}
if (Disponibilite::estLibre($db, 2, '2027-03-02', '2027-03-04')) {
    fwrite(STDERR, "La fermeture n'a pas bloqué les dates.\n");
    exit(1);
}
if (!Disponibilite::estLibre($db, 2, '2027-02-27', '2027-03-01')) {
    fwrite(STDERR, "Le départ le premier jour de fermeture a été bloqué.\n");
    exit(1);
}

echo "R2 : 7 cas vérifiés.\n";
