<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\EvaluationDemande;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$cas = [
    ['Ylang 2 adultes + 1 enfant', ['id_bungalow'=>1,'arrivee'=>'2027-02-10','depart'=>'2027-02-13','adultes'=>2,'enfants'=>1], '2026-12-18', false],
    ['Vanille 2 adultes + 4 enfants', ['id_bungalow'=>2,'arrivee'=>'2027-02-10','depart'=>'2027-02-13','adultes'=>2,'enfants'=>4], '2026-12-18', true],
    ['Vanille 2 adultes + 5 enfants', ['id_bungalow'=>2,'arrivee'=>'2027-02-10','depart'=>'2027-02-13','adultes'=>2,'enfants'=>5], '2026-12-18', false],
    ['Ylang chevauchement partiel', ['id_bungalow'=>1,'arrivee'=>'2027-01-13','depart'=>'2027-01-15','adultes'=>2,'enfants'=>0], '2026-12-18', false],
    ['Ylang arrivée le jour du départ', ['id_bungalow'=>1,'arrivee'=>'2027-01-16','depart'=>'2027-01-18','adultes'=>2,'enfants'=>0], '2026-12-18', true],
    ['Vanille fermeture', ['id_bungalow'=>2,'arrivee'=>'2027-03-02','depart'=>'2027-03-04','adultes'=>2,'enfants'=>0], '2026-12-18', false],
    ['Date impossible seule', ['id_bungalow'=>2,'arrivee'=>'2027-02-30','depart'=>'2027-03-04','adultes'=>0,'enfants'=>5], '2026-12-18', false],
    ['Bungalow absent', ['id_bungalow'=>999,'arrivee'=>'2027-02-10','depart'=>'2027-02-13','adultes'=>2,'enfants'=>0], '2026-12-18', false],
];
foreach ($cas as [$nom, $demande, $jour, $attendu]) {
    $resultat = EvaluationDemande::evaluer($db, $demande, $jour);
    $ok = $attendu ? $resultat['erreurs'] === [] : $resultat['erreurs'] !== [];
    if (!$ok) {
        fwrite(STDERR, "Échec : $nom\n");
        exit(1);
    }
    echo "OK $nom\n";
}
