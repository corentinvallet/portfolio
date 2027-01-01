<?php
require __DIR__ . '/../../suivi/lib/auth.php';
require __DIR__ . '/../../suivi/lib/nav.php';
require __DIR__ . '/../../suivi/lib/crm.php';
require __DIR__ . '/../../suivi/lib/crm-devis.php';
require_admin();
header('Cache-Control: no-store');

$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare('SELECT * FROM crm_contacts WHERE id = ?');
$st->execute([$id]);
$c = $st->fetch();
if (!$c) crm_flash('/crm.php', 'error', 'Fiche introuvable.');
$url = '/crm-fiche.php?id=' . $id;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? null)) crm_flash($url, 'error', 'Session expirée, réessayez.');

  switch (crm_post('action')) {
    case 'save':
      [$f, $err] = crm_fields();
      if ($err) crm_flash($url, 'error', $err);
      $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($f)));
      db()->prepare("UPDATE crm_contacts SET $set WHERE id = ?")->execute([...array_values($f), $id]);
      crm_flash($url, 'ok', 'Fiche enregistrée.');

    case 'echange':
      $body = crm_post('body');
      $day  = crm_date(crm_post('happened'));
      $kind = crm_post('kind');
      if ($body === '' || mb_strlen($body) > 5000 || !$day || !isset(CRM_KINDS[$kind])) {
        crm_flash($url, 'error', "Échange incomplet ou trop long (5000 caractères maximum).");
      }
      db()->prepare('INSERT INTO crm_echanges (contact_id, happened, kind, body) VALUES (?, ?, ?, ?)')
          ->execute([$id, $day, $kind, $body]);
      crm_flash($url, 'ok', 'Échange ajouté.');

        case 'relance':
      $action = crm_post('next_action');
      $date   = crm_date(crm_post('next_date'));
      if (!$date || mb_strlen($action) > 190) crm_flash($url, 'error', 'Indiquez une date (et une action de 190 caractères maximum).');
      if (crm_post('faite') === '1' && $c['next_date']) {
        db()->prepare('INSERT INTO crm_echanges (contact_id, happened, kind, body) VALUES (?, ?, ?, ?)')
            ->execute([$id, date('Y-m-d'), 'note', 'Relance faite : ' . ($c['next_action'] ?: 'relancer')]);
      }
      db()->prepare('UPDATE crm_contacts SET next_action = ?, next_date = ? WHERE id = ?')->execute([$action, $date, $id]);
      crm_flash($url, 'ok', 'Relance programmée.');

    case 'repousser':
      $delais = ['jour' => '+1 day', 'semaine' => '+1 week', 'mois' => '+1 month'];
      $choix  = crm_post('delai');
      if (isset($delais[$choix])) {
        /* Une relance en retard repart d'aujourd'hui */
        $base = max($c['next_date'] ?: date('Y-m-d'), date('Y-m-d'));
        $date = date('Y-m-d', strtotime($base . ' ' . $delais[$choix]));
      } else {
        $date = crm_date(crm_post('autre_date'));
      }
      if (!$date) crm_flash($url, 'error', 'Choisissez la nouvelle date.');
      db()->prepare('UPDATE crm_contacts SET next_date = ? WHERE id = ?')->execute([$date, $id]);
      crm_flash($url, 'ok', 'Relance repoussée au ' . crm_day($date) . '.');

    case 'renommer':
      $action = crm_post('next_action');
      if (mb_strlen($action) > 190) crm_flash($url, 'error', 'Libellé trop long (190 caractères maximum).');
      db()->prepare('UPDATE crm_contacts SET next_action = ? WHERE id = ?')->execute([$action, $id]);
      crm_flash($url, 'ok', 'Libellé modifié.');

    case 'delete_echange':
      db()->prepare('DELETE FROM crm_echanges WHERE id = ? AND contact_id = ?')->execute([(int)crm_post('echange_id'), $id]);
      crm_flash($url, 'ok', 'Échange supprimé.');
    case 'delete':
      $st = db()->prepare('SELECT COUNT(*) FROM crm_devis WHERE contact_id = ?');
      $st->execute([$id]);
      if ($st->fetchColumn()) crm_flash($url, 'error', "Cette fiche a des devis : supprimez-les d'abord.");
      db()->prepare('DELETE FROM crm_echanges WHERE contact_id = ?')->execute([$id]);
      db()->prepare('DELETE FROM crm_contacts WHERE id = ?')->execute([$id]);
      crm_flash('/crm.php', 'ok', 'Fiche supprimée.');

    default:
      crm_flash($url, 'error', 'Action inconnue.');
  }
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$st = db()->prepare('SELECT id, happened, kind, body FROM crm_echanges WHERE contact_id = ? ORDER BY happened DESC, id DESC');
$st->execute([$id]);
$history = $st->fetchAll();
$token = h(csrf_token());

crm_head($c['company']);
?>
  <div class="eyebrow"><?= h(CRM_STAGES[$c['stage']] ?? '') ?></div>
  <h1><?= h($c['company']) ?></h1>
  <p class="crm-contact">
    <?php if ($c['phone']): ?><a class="btn btn-ghost btn-sm" href="tel:<?= h(preg_replace('/[^0-9+]/', '', $c['phone'])) ?>">Appeler</a><?php endif; ?>
    <?php if ($c['email']): ?><a class="btn btn-ghost btn-sm" href="mailto:<?= h($c['email']) ?>">Écrire</a><?php endif; ?>
    <?php if ($c['website']): ?><a class="btn btn-ghost btn-sm" href="<?= h($c['website']) ?>" target="_blank" rel="noopener noreferrer">Voir le site ↗</a><?php endif; ?>
  </p>
  <?php crm_show_flash($flash); ?>

    <section class="panel">
    <h2>Prochaine relance</h2>
    <?php if ($c['next_date']): ?>
      <p class="<?= $c['next_date'] < date('Y-m-d') ? 'crm-late' : '' ?>">Prévue le <?= h(crm_day($c['next_date'])) ?></p>
      <form method="post" class="inline-form" style="margin:0 0 12px">
        <input type="hidden" name="csrf" value="<?= $token ?>">
        <input type="hidden" name="action" value="renommer">
        <input name="next_action" value="<?= h($c['next_action']) ?>" aria-label="Libellé de la relance" maxlength="190">
        <button class="btn btn-ghost btn-sm" type="submit">Modifier le libellé</button>
      </form>
      <form method="post" class="inline-form">
        <input type="hidden" name="csrf" value="<?= $token ?>">
        <input type="hidden" name="action" value="repousser">
        <span class="label">Repousser</span>
        <button class="btn btn-ghost btn-sm" name="delai" value="jour">+1 jour</button>
        <button class="btn btn-ghost btn-sm" name="delai" value="semaine">+1 semaine</button>
        <button class="btn btn-ghost btn-sm" name="delai" value="mois">+1 mois</button>
        <input name="autre_date" type="date" aria-label="Autre date">
        <button class="btn btn-ghost btn-sm" name="delai" value="date">À cette date</button>
      </form>
    <?php endif; ?>
    <form method="post" class="inline-form">
      <input type="hidden" name="csrf" value="<?= $token ?>">
      <input type="hidden" name="action" value="relance">
      <input name="next_action" placeholder="Nouvelle action (rappeler, envoyer le devis…)" aria-label="Action" maxlength="190">
      <input name="next_date" type="date" aria-label="Échéance" required>
      <?php if ($c['next_date']): ?><label><input type="checkbox" name="faite" value="1"> La relance actuelle est faite</label><?php endif; ?>
      <button class="btn btn-primary btn-sm" type="submit">Programmer</button>
    </form>
  </section>

  <section class="panel">
    <h2>Historique des échanges</h2>
      <?php crm_devis_bloc($id); ?>
    <form method="post" class="crm-add">
      <input type="hidden" name="csrf" value="<?= $token ?>">
      <input type="hidden" name="action" value="echange">
      <div class="crm-add-head">
        <select name="kind" aria-label="Type d'échange"><?= crm_options(CRM_KINDS, 'appel') ?></select>
        <input name="happened" type="date" value="<?= date('Y-m-d') ?>" aria-label="Date" required>
      </div>
      <textarea name="body" rows="3" maxlength="5000" placeholder="Ce qui s'est dit" aria-label="Contenu" required></textarea>
      <button class="btn btn-primary btn-sm" type="submit">Ajouter</button>
    </form>

    <?php if (!$history): ?><p class="note">Aucun échange pour le moment.</p><?php endif; ?>
    <?php foreach ($history as $e): ?>
      <article class="crm-event">
        <div class="label"><?= h(crm_day($e['happened'])) ?> · <?= h(CRM_KINDS[$e['kind']] ?? $e['kind']) ?></div>
        <p><?= nl2br(h($e['body'])) ?></p>
        <form method="post" onsubmit="return confirm('Supprimer cet échange ?')">
          <input type="hidden" name="csrf" value="<?= $token ?>">
          <input type="hidden" name="action" value="delete_echange">
          <input type="hidden" name="echange_id" value="<?= (int)$e['id'] ?>">
          <button class="crm-del" type="submit">Supprimer</button>
        </form>
      </article>
    <?php endforeach; ?>
  </section>

  <section class="panel">
    <h2>Fiche</h2>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= $token ?>">
      <input type="hidden" name="action" value="save">
      <?php crm_inputs($c); ?>
      <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
  </section>

  <form method="post" onsubmit="return confirm('Supprimer cette fiche et tout son historique ? Action définitive.')">
    <input type="hidden" name="csrf" value="<?= $token ?>">
    <input type="hidden" name="action" value="delete">
    <button class="btn btn-ghost btn-sm" type="submit">Supprimer la fiche</button>
  </form>
<?php crm_foot();
