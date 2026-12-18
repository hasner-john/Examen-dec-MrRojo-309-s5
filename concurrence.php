<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;

function nouvelleBaseTemporaire(): array
{
    $fichier = tempnam(sys_get_temp_dir(), 'concurrence-bungalows-');
    $dsn = 'sqlite:' . $fichier;
    $a = new PDO($dsn);
    $a->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $a->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $a->exec('PRAGMA foreign_keys = ON');
    $a->exec('PRAGMA busy_timeout = 0');
    $a->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $a->exec(file_get_contents(__DIR__ . '/seed.sql'));

    $b = new PDO($dsn);
    $b->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $b->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $b->exec('PRAGMA foreign_keys = ON');
    $b->exec('PRAGMA busy_timeout = 0');
    return [$fichier, $a, $b];
}

function nettoyerBaseTemporaire(string $fichier): void
{
    unset($GLOBALS['connexionA'], $GLOBALS['connexionB']);
    foreach ([$fichier, $fichier . '-journal', $fichier . '-wal', $fichier . '-shm'] as $chemin) {
        if (file_exists($chemin)) {
            unlink($chemin);
        }
    }
}

function insererSansTransaction(PDO $db, string $client): void
{
    $sql = "INSERT INTO reservation
        (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
        VALUES (2, :nom, :email, '2027-02-10', '2027-02-13', 2, 0, 'CONFIRMEE', 612000, 12000, 184000, '2026-12-18')";
    $db->prepare($sql)->execute([':nom' => $client, ':email' => strtolower($client) . '@exemple.mg']);
}

$demande = [
    'id_bungalow' => 2,
    'nom_client' => 'Client sûr',
    'email' => 'sur@exemple.mg',
    'arrivee' => '2027-02-10',
    'depart' => '2027-02-13',
    'adultes' => 2,
    'enfants' => 0,
];

[$fichier, $connexionA, $connexionB] = nouvelleBaseTemporaire();
$aVuLibre = Disponibilite::estLibre($connexionA, 2, $demande['arrivee'], $demande['depart']);
$bVuLibre = Disponibilite::estLibre($connexionB, 2, $demande['arrivee'], $demande['depart']);
if ($aVuLibre && $bVuLibre) {
    insererSansTransaction($connexionA, 'Alice');
    insererSansTransaction($connexionB, 'Bob');
}
$doublons = (int) $connexionA->query(
    "SELECT COUNT(*) FROM reservation WHERE id_bungalow = 2 AND arrivee = '2027-02-10' AND depart = '2027-02-13' AND statut = 'CONFIRMEE'"
)->fetchColumn();
echo "Sans verrou : les deux vérifications voient libre ; réservations confirmées = $doublons.\n";
if ($doublons !== 2) {
    fwrite(STDERR, "La démonstration sans verrou n'a pas produit les deux lignes attendues.\n");
    exit(1);
}
$connexionA = $connexionB = null;
nettoyerBaseTemporaire($fichier);

[$fichier, $connexionA, $connexionB] = nouvelleBaseTemporaire();
$connexionA->exec('BEGIN IMMEDIATE');
insererSansTransaction($connexionA, 'Premier client');
$enCours = Reservation::reserver($connexionB, $demande, '2026-12-18');
if ($enCours['erreurs'] === []) {
    fwrite(STDERR, "La méthode protégée aurait dû refuser pendant que l'autre transaction détient le verrou.\n");
    exit(1);
}
$connexionA->commit();
$apresCommit = Reservation::reserver($connexionB, $demande, '2026-12-18');
if ($apresCommit['erreurs'] === []) {
    fwrite(STDERR, "La méthode protégée aurait dû refuser après l'enregistrement du premier client.\n");
    exit(1);
}
echo "Avec BEGIN IMMEDIATE : seconde demande refusée sous verrou, puis refusée comme occupée après COMMIT.\n";
$connexionA = $connexionB = null;
nettoyerBaseTemporaire($fichier);
