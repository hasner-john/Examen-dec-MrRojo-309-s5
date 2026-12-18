<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\EvaluationDemande;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$cas = [
    ['A', 2, '2027-02-04', '2027-02-07', 'client@exemple.mg', 2, 0, '2026-12-18', [3,612000,0,612000,12000,624000,184000]],
    ['B', 2, '2027-02-08', '2027-02-15', 'client@exemple.mg', 2, 0, '2026-12-18', [7,1332000,10,1198800,28000,1226800,360000]],
    ['C', 2, '2027-02-08', '2027-02-15', 'faly@exemple.mg', 2, 0, '2026-12-18', [7,1332000,10,1198800,28000,1226800,360000]],
    ['D', 2, '2027-02-08', '2027-02-13', 'faly@exemple.mg', 3, 1, '2026-12-18', [5,936000,8,861120,30000,891120,259000]],
    ['D2', 2, '2027-02-08', '2027-02-13', 'rakoto@exemple.mg', 2, 0, '2026-12-18', [5,936000,5,889200,20000,909200,267000]],
    ['E', 2, '2027-07-13', '2027-07-18', 'faly@exemple.mg', 2, 0, '2026-12-18', [5,1350000,0,1350000,20000,1370000,405000]],
    ['F', 3, '2027-03-01', '2027-03-15', 'client@exemple.mg', 2, 0, '2026-12-18', [14,3700000,15,3145000,28000,3173000,944000]],
    ['G', 3, '2027-03-01', '2027-03-11', 'client@exemple.mg', 2, 0, '2027-02-26', [10,2600000,10,2340000,28000,2368000,2340000]],
    ['H', 2, '2027-12-28', '2028-01-03', 'client@exemple.mg', 2, 2, '2026-12-18', [6,1728000,0,1728000,24000,1752000,519000]],
];
foreach ($cas as [$nom, $bungalow, $arrivee, $depart, $email, $adultes, $enfants, $jour, $attendu]) {
    $resultat = EvaluationDemande::evaluer($db, [
        'id_bungalow' => $bungalow,
        'arrivee' => $arrivee,
        'depart' => $depart,
        'email' => $email,
        'adultes' => $adultes,
        'enfants' => $enfants,
    ], $jour);
    if ($resultat['erreurs'] !== []) {
        fwrite(STDERR, "$nom : refus inattendu : " . implode(' ', $resultat['erreurs']) . "\n");
        exit(1);
    }
    $recu = [$resultat['nuits'], $resultat['sous_total'], $resultat['remise_pourcentage'], $resultat['net'], $resultat['taxe'], $resultat['total'], $resultat['acompte']];
    if ($recu !== $attendu) {
        fwrite(STDERR, "$nom : attendu " . json_encode($attendu) . ', reçu ' . json_encode($recu) . "\n");
        exit(1);
    }
    echo "OK exemple $nom\n";
}
