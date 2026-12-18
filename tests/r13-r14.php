<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Disponibilite;

function baseAvecReservationRakoto(): PDO
{
    $db = Base::enMemoire();
    $db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
    return $db;
}
function reservationHauteSaison(): PDO
{
    $db = baseAvecReservationRakoto();
    $db->exec("INSERT INTO reservation (id, id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) VALUES
        (50, 2, 'Client test', 'test@exemple.mg', '2027-08-10', '2027-08-15', 2, 0, 'CONFIRMEE', 1458000, 20000, 438000, '2026-12-18')");
    return $db;
}
$casRakoto = [
    ['2026-12-27', 0, 137000, 0],
    ['2027-01-03', 30, 200, 0],
    ['2027-01-05', 70, 0, 182200],
    ['2027-01-08', 70, 0, 182200],
    ['2027-01-09', 100, 0, 319000],
];
foreach ($casRakoto as [$jour, $pct, $remboursement, $reste]) {
    $db = baseAvecReservationRakoto();
    $r = Annulation::annuler($db, 3, $jour);
    if ($r['erreurs'] !== [] || $r['pourcentage'] !== $pct || $r['remboursement'] !== $remboursement || $r['reste_du'] !== $reste) {
        fwrite(STDERR, "Échec Rakoto au $jour : " . json_encode($r, JSON_UNESCAPED_UNICODE) . "\n");
        exit(1);
    }
}
$casHaute = [
    ['2027-07-13', 0, 438000, 0],
    ['2027-07-27', 30, 600, 0],
    ['2027-07-28', 70, 0, 582600],
    ['2027-08-06', 70, 0, 582600],
    ['2027-08-07', 100, 0, 1020000],
];
foreach ($casHaute as [$jour, $pct, $remboursement, $reste]) {
    $db = reservationHauteSaison();
    $r = Annulation::annuler($db, 50, $jour);
    if ($r['erreurs'] !== [] || $r['pourcentage'] !== $pct || $r['remboursement'] !== $remboursement || $r['reste_du'] !== $reste) {
        fwrite(STDERR, "Échec haute saison au $jour : " . json_encode($r, JSON_UNESCAPED_UNICODE) . "\n");
        exit(1);
    }
}
$casFrontiereArrivee = [
    ['2027-09-15', '2027-08-31', 30], // arrivée encore en haute saison
    ['2027-09-16', '2027-09-01', 0], // arrivée en saison moyenne
];
foreach ($casFrontiereArrivee as [$arrivee, $jour, $pct]) {
    $db = baseAvecReservationRakoto();
    $db->exec("INSERT INTO reservation (id, id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le) VALUES
        (51, 2, 'Client test', 'test@exemple.mg', '$arrivee', '2027-09-20', 2, 0, 'CONFIRMEE', 100000, 20000, 30000, '2026-12-18')");
    $r = Annulation::annuler($db, 51, $jour);
    if ($r['erreurs'] !== [] || $r['pourcentage'] !== $pct) {
        fwrite(STDERR, "La frontière de haute saison à l’arrivée a échoué : " . json_encode($r, JSON_UNESCAPED_UNICODE) . "\n");
        exit(1);
    }
}
$db = baseAvecReservationRakoto();
$premiereAnnulation = Annulation::annuler($db, 3, '2027-01-03');
if ($premiereAnnulation['erreurs'] !== []) {
    fwrite(STDERR, "La première annulation du séjour de Rakoto aurait dû passer.\n");
    exit(1);
}
$deuxiemeAnnulation = Annulation::annuler($db, 3, '2027-01-03');
if ($deuxiemeAnnulation['erreurs'] === []) {
    fwrite(STDERR, "Une réservation déjà annulée aurait dû être refusée.\n");
    exit(1);
}
if (!Disponibilite::estLibre($db, 1, '2027-01-10', '2027-01-14')) {
    fwrite(STDERR, "La réservation annulée bloque encore le bungalow.\n");
    exit(1);
}
$nouvelleReservation = \Bungalows\Reservation::reserver($db, [
    'id_bungalow' => 1,
    'nom_client' => 'Nouveau client',
    'email' => 'nouveau@exemple.mg',
    'arrivee' => '2027-01-10',
    'depart' => '2027-01-14',
    'adultes' => 2,
    'enfants' => 0,
], '2027-01-03');
if ($nouvelleReservation['erreurs'] !== [] || $nouvelleReservation['id'] === null) {
    fwrite(STDERR, "Le séjour libéré après annulation aurait dû pouvoir être réservé à nouveau.\n");
    exit(1);
}
foreach ([[9999, '2026-12-27'], [3, '2027-01-14'], [3, '2027-01-15']] as [$id, $jour]) {
    $db = baseAvecReservationRakoto();
    if (Annulation::annuler($db, $id, $jour)['erreurs'] === []) {
        fwrite(STDERR, "Une annulation refusée a été acceptée.\n");
        exit(1);
    }
}
echo "R13/R14 : 12 paliers, 4 refus, libération du bungalow et nouvelle réservation vérifiés.\n";
