<?php
$e = fn ($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$ar = fn ($n) => number_format((int) $n, 0, ',', ' ') . ' Ar';
$s = $saisie;
?><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Bungalows de Nosy Be</title>
<style>
  :root { color-scheme: light; --bleu: #222e76; --vert: #76b729; --texte: #1c2230; --bord: #e3e7ef; }
  * { box-sizing: border-box; }
  body { margin: 0; color: var(--texte); background: #f3f5fa; font-family: system-ui, sans-serif; line-height: 1.5; }
  header { display: flex; align-items: baseline; gap: 8px; background: var(--bleu); color: #fff; padding: 16px max(20px, calc((100% - 980px) / 2)); box-shadow: 0 2px 8px #18204d33; }
  header strong { letter-spacing: .02em; }
  header span { color: #bce77e; font-size: .94rem; }
  main { max-width: 1020px; margin: 0 auto; padding: 26px 20px 40px; display: grid; gap: 18px; }
  section { min-width: 0; background: #fff; border: 1px solid #e8ebf2; border-radius: 12px; padding: 20px; box-shadow: 0 4px 14px #20294a0d; }
  section.ok { border-color: #cce5b5; background: #fbfff7; }
  section.erreur { border-color: #f0c9ce; background: #fffafa; }
  h2 { margin: 0 0 16px; padding-bottom: 9px; color: var(--bleu); border-bottom: 1px solid var(--bord); font-size: 1.08rem; }
  form.grille { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; align-items: end; }
  label { display: grid; gap: 6px; color: #41495a; font-size: .84rem; font-weight: 600; }
  input, select, button { min-width: 0; padding: 9px 11px; font: inherit; border-radius: 7px; }
  input, select { width: 100%; color: var(--texte); background: #fff; border: 1px solid #ccd2df; transition: border-color .15s, box-shadow .15s; }
  input:focus, select:focus { outline: 0; border-color: #5364c4; box-shadow: 0 0 0 3px #5364c426; }
  button { background: var(--bleu); color: #fff; border: 0; font-weight: 650; cursor: pointer; transition: transform .15s, background .15s, box-shadow .15s; }
  button:hover { background: #303e91; box-shadow: 0 3px 8px #222e7633; transform: translateY(-1px); }
  button:focus-visible { outline: 3px solid #a8c7ff; outline-offset: 2px; }
  button.vert { background: #5c951b; }
  button.vert:hover { background: #4c7e15; }
  table { border-collapse: separate; border-spacing: 0; width: 100%; font-size: .9rem; }
  th, td { border-bottom: 1px solid var(--bord); padding: 9px 10px; text-align: left; }
  th { color: #38416a; background: #f7f8fc; font-size: .82rem; }
  tr:last-child td { border-bottom: 0; }
  tbody tr:hover, table tr:hover { background: #f8f9fd; }
  td.n, th.n { text-align: right; white-space: nowrap; }
  .ok { color: #2d6a00; } .erreur { color: #a51f32; }
  .annulee { color: #888; text-decoration: line-through; }
  details { margin-top: 14px; }
  details summary { width: fit-content; color: var(--bleu); cursor: pointer; font-weight: 600; }
  details summary:hover { text-decoration: underline; }
  small { color: #626a79; }
  @media (max-width: 700px) {
    header { display: block; padding: 14px 18px; }
    header span { display: block; }
    main { padding: 16px 12px 28px; gap: 14px; }
    section { padding: 16px; border-radius: 10px; }
    form.grille { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
    section:last-child { overflow-x: auto; }
  }
  @media (max-width: 460px) {
    form.grille { grid-template-columns: 1fr; }
    section { padding: 14px; }
    th, td { padding: 8px; }
  }
</style>
</head>
<body>
<header><strong>Bungalows de Nosy Be</strong> <span>— simulateur de réservation</span></header>
<main>

<?php if ($message): ?>
  <section class="<?= $e($message['type']) ?>"><?= $e($message['texte']) ?></section>
<?php endif; ?>

<section>
  <h2>Demande de séjour</h2>
  <form method="post" action="/devis" class="grille">
    <label>Bungalow
      <select name="id_bungalow">
        <?php foreach ($bungalows as $b): ?>
          <option value="<?= $e($b['id']) ?>" <?= ((int) ($s['id_bungalow'] ?? 1) === (int) $b['id']) ? 'selected' : '' ?>>
            <?= $e($b['nom']) ?> — <?= $e($b['capacite']) ?> pl. — <?= $ar($b['prix_base']) ?>/nuit
          </option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Nom du client <input name="nom_client" value="<?= $e($s['nom_client'] ?? '') ?>"></label>
    <label>Email <input name="email" value="<?= $e($s['email'] ?? '') ?>"></label>
    <label>Arrivée <input type="date" name="arrivee" value="<?= $e($s['arrivee'] ?? '') ?>"></label>
    <label>Départ <input type="date" name="depart" value="<?= $e($s['depart'] ?? '') ?>"></label>
    <label>Date du jour (simulation) <input type="date" name="jour" value="<?= $e($jour) ?>"></label>
    <label>Adultes <input type="number" name="adultes" min="0" value="<?= $e($s['adultes'] ?? 2) ?>"></label>
    <label>Enfants (moins de 12 ans) <input type="number" name="enfants" min="0" value="<?= $e($s['enfants'] ?? 0) ?>"></label>
    <label>&nbsp;<button type="submit">Calculer le devis</button></label>
  </form>
</section>

<section>
  <h2>Rechercher la prochaine arrivée libre</h2>
  <form method="post" action="/recherche-libre" class="grille">
    <label>Bungalow
      <select name="id_bungalow">
        <?php foreach ($bungalows as $b): ?>
          <option value="<?= $e($b['id']) ?>"><?= $e($b['nom']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Début de recherche <input type="date" name="debut" required></label>
    <label>Nombre de nuits <input type="number" name="nuits" min="1" max="30" value="1" required></label>
    <label>&nbsp;<button type="submit">Chercher sur un an</button></label>
  </form>
  <?php if ($rechercheLibre !== null): ?>
    <?php if ($rechercheLibre['erreurs'] !== []): ?>
      <ul class="erreur"><?php foreach ($rechercheLibre['erreurs'] as $texte): ?><li><?= $e($texte) ?></li><?php endforeach; ?></ul>
    <?php elseif ($rechercheLibre['arrivee'] === null): ?>
      <p>Aucune période libre trouvée dans l’horizon d’un an.</p>
    <?php else: ?>
      <p class="ok">Première période libre : <?= $e($rechercheLibre['arrivee']) ?> → <?= $e($rechercheLibre['depart']) ?>.</p>
    <?php endif; ?>
  <?php endif; ?>
</section>

<?php if ($resultat): ?>
<section>
  <h2>Résultat</h2>
  <?php if (!empty($resultat['erreurs'])): ?>
    <ul class="erreur">
      <?php foreach ($resultat['erreurs'] as $texte): ?><li><?= $e($texte) ?></li><?php endforeach; ?>
    </ul>
  <?php endif; ?>
  <?php if (!empty($resultat['lignes'])): ?>
    <table>
      <?php foreach ($resultat['lignes'] as [$libelle, $valeur]): ?>
        <tr><td><?= $e($libelle) ?></td><td class="n"><?= $libelle === 'Nombre de nuits' ? $e($valeur) : (is_int($valeur) ? $ar($valeur) : $e($valeur)) ?></td></tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
  <?php if (!empty($resultat['detail'])): ?>
    <details><summary>Détail nuit par nuit</summary>
      <table>
        <?php foreach ($resultat['detail'] as [$nuit, $prix]): ?>
          <tr><td><?= $e($nuit) ?></td><td class="n"><?= $ar($prix) ?></td></tr>
        <?php endforeach; ?>
      </table>
    </details>
  <?php endif; ?>
  <?php if (!empty($resultat['reservable'])): ?>
    <form method="post" action="/reserver" style="margin-top:12px">
      <?php foreach (['id_bungalow', 'nom_client', 'email', 'arrivee', 'depart', 'adultes', 'enfants'] as $c): ?>
        <input type="hidden" name="<?= $c ?>" value="<?= $e($s[$c] ?? '') ?>">
      <?php endforeach; ?>
      <input type="hidden" name="jour" value="<?= $e($jour) ?>">
      <button class="vert" type="submit">Réserver et verser l'acompte</button>
    </form>
  <?php endif; ?>
</section>
<?php endif; ?>

<section>
  <h2>Réservations</h2>
  <table>
    <tr><th>N°</th><th>Bungalow</th><th>Client</th><th>Séjour</th><th class="n">Net</th><th class="n">Versé</th><th>Statut</th><th></th></tr>
    <?php foreach ($reservations as $r): ?>
      <tr class="<?= $r['statut'] === 'ANNULEE' ? 'annulee' : '' ?>">
        <td><?= $e($r['id']) ?></td><td><?= $e($r['bungalow']) ?></td><td><?= $e($r['nom_client']) ?></td>
        <td><?= $e($r['arrivee']) ?> → <?= $e($r['depart']) ?></td>
        <td class="n"><?= $ar($r['net']) ?></td><td class="n"><?= $ar($r['verse']) ?></td>
        <td><?= $e($r['statut']) ?><?= $r['statut'] === 'ANNULEE' ? ' (pénalité ' . $ar($r['penalite']) . ', remb. ' . $ar($r['remboursement']) . ')' : '' ?></td>
        <td><?php if ($r['statut'] === 'CONFIRMEE'): ?>
          <form method="post" action="/annuler/<?= $e($r['id']) ?>"><input type="hidden" name="jour" value="<?= $e($jour) ?>"><button>Annuler</button></form>
        <?php endif; ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <p><small>Date du jour utilisée pour l'annulation : <?= $e($jour) ?> (modifiable dans le formulaire).</small></p>
</section>
</main>
</body>
</html>
