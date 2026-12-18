<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\ProchaineDisponibilite;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$libre = ProchaineDisponibilite::chercher($db, 1, '2027-01-10', 2);
if ($libre !== ['erreurs' => [], 'arrivee' => '2027-01-16', 'depart' => '2027-01-18']) {
    fwrite(STDERR, "La première période libre de deux nuits est incorrecte : " . json_encode($libre) . "\n");
    exit(1);
}

$db->exec("INSERT INTO fermeture (id_bungalow, debut, fin, motif) VALUES (3, '2027-05-01', '2028-05-01', 'test horizon')");
$aucune = ProchaineDisponibilite::chercher($db, 3, '2027-05-01', 1);
if ($aucune !== ['erreurs' => [], 'arrivee' => null, 'depart' => null]) {
    fwrite(STDERR, "La recherche aurait dû ne rien trouver dans l'horizon d'un an.\n");
    exit(1);
}

foreach ([[1, '2027-02-30', 1], [1, '2027-01-01', 0], [1, '2027-01-01', 31], [999, '2027-01-01', 1]] as [$id, $date, $nuits]) {
    if (ProchaineDisponibilite::chercher($db, $id, $date, $nuits)['erreurs'] === []) {
        fwrite(STDERR, "Une entrée invalide de recherche a été acceptée.\n");
        exit(1);
    }
}

echo "Bonus A : prochaine arrivée libre, horizon vide et entrées invalides vérifiés.\n";
