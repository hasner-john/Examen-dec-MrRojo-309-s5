<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Base;

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));
$db->exec(file_get_contents(__DIR__ . '/../bonus-declencheur.sql'));
$db->exec(file_get_contents(__DIR__ . '/../bonus-declencheur.sql'));

$sql = "INSERT INTO reservation
    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, statut, net, taxe, verse, cree_le)
    VALUES (:bungalow, :nom, :email, :arrivee, :depart, 2, 0, :statut, 100000, 4000, 30000, '2026-12-18')";
$ajouter = $db->prepare($sql);
$inserer = static function (int $bungalow, string $nom, string $arrivee, string $depart, string $statut = 'CONFIRMEE') use ($ajouter): void {
    $ajouter->execute([
        ':bungalow' => $bungalow,
        ':nom' => $nom,
        ':email' => strtolower(str_replace(' ', '.', $nom)) . '@exemple.mg',
        ':arrivee' => $arrivee,
        ':depart' => $depart,
        ':statut' => $statut,
    ]);
};

$inserer(1, 'Premier client', '2027-04-10', '2027-04-12');
$chevauchementRefuse = false;
try {
    $inserer(1, 'Client en conflit', '2027-04-11', '2027-04-13');
} catch (PDOException $erreur) {
    $chevauchementRefuse = str_contains($erreur->getMessage(), 'CHEVAUCHEMENT');
}
if (!$chevauchementRefuse) {
    fwrite(STDERR, "Le déclencheur n'a pas signalé CHEVAUCHEMENT pour deux nuits communes.\n");
    exit(1);
}

$inserer(1, 'Client du départ', '2027-04-12', '2027-04-14');
$inserer(1, 'Ancien annulé', '2027-04-10', '2027-04-12', 'ANNULEE');
$inserer(2, 'Autre bungalow', '2027-04-11', '2027-04-13');

$confirmesYlang = (int) $db->query(
    "SELECT COUNT(*) FROM reservation WHERE id_bungalow = 1 AND statut = 'CONFIRMEE' AND arrivee >= '2027-04-10' AND depart <= '2027-04-14'"
)->fetchColumn();
if ($confirmesYlang !== 2) {
    fwrite(STDERR, "Le départ le jour de l'arrivée suivante ou les exceptions ont été bloqués.\n");
    exit(1);
}

echo "Bonus B : chevauchement refusé par INSERT direct ; bornes adjacentes, annulation et autre bungalow acceptés.\n";
