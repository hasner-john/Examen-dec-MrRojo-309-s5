<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Reservation;

function demandeTest(array $modifications = []): array
{
    return $modifications + [
        'id_bungalow' => 2,
        'nom_client' => 'Client test',
        'email' => 'client@exemple.mg',
        'arrivee' => '2027-02-10',
        'depart' => '2027-02-13',
        'adultes' => 2,
        'enfants' => 0,
    ];
}

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$premiere = Reservation::reserver($db, demandeTest(), '2026-12-18');
if ($premiere['erreurs'] !== [] || $premiere['id'] === null || $db->inTransaction()) {
    fwrite(STDERR, "La première réservation aurait dû être enregistrée et validée.\n");
    exit(1);
}
$ligne = $db->query('SELECT * FROM reservation WHERE id = ' . $premiere['id'])->fetch();
if ($ligne['statut'] !== 'CONFIRMEE' || (int) $ligne['verse'] !== $premiere['devis']['acompte']) {
    fwrite(STDERR, "La réservation n'a pas gardé le devis et l'acompte attendus.\n");
    exit(1);
}
$seconde = Reservation::reserver($db, demandeTest(), '2026-12-18');
if ($seconde['erreurs'] === [] || $db->inTransaction()) {
    fwrite(STDERR, "La seconde demande identique aurait dû être refusée sans transaction ouverte.\n");
    exit(1);
}

$refus = Reservation::reserver($db, demandeTest(['adultes' => 0]), '2026-12-18');
if ($refus['erreurs'] === [] || $db->inTransaction()) {
    fwrite(STDERR, "Un refus de validation doit fermer sa transaction.\n");
    exit(1);
}

$fichier = tempnam(sys_get_temp_dir(), 'bungalows-');
$chemin = 'sqlite:' . $fichier;
$a = new PDO($chemin);
$a->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$a->exec('PRAGMA busy_timeout = 0');
$a->exec(file_get_contents(__DIR__ . '/../schema.sql'));
$a->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$b = new PDO($chemin);
$b->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$a->exec('BEGIN IMMEDIATE');
$verrouille = Reservation::reserver($b, demandeTest(), '2026-12-18');
$a->rollBack();
if ($verrouille['erreurs'] === [] || $b->inTransaction()) {
    fwrite(STDERR, "Une seconde connexion aurait dû être refusée pendant le verrou.\n");
    exit(1);
}
unset($a, $b);
unlink($fichier);

echo "Réservation : enregistrement, doublon, validation et verrou vérifiés.\n";
