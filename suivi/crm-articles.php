<?php
require __DIR__ . '/../../suivi/lib/auth.php';
require __DIR__ . '/../../suivi/lib/nav.php';
require __DIR__ . '/../../suivi/lib/crm.php';
require __DIR__ . '/../../suivi/lib/crm-devis.php';
require_admin();
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? null)) crm_flash('/crm-articles.php', 'error', 'Session expirée, réessayez.');
  $id = (int)crm_post('id');

  if (crm_post('action') === 'toggle') {
    db()->prepare('UPDATE crm_articles SET active = 1 - active WHERE id = ?')->execute([$id]);
    crm_flash('/crm-articles.php', 'ok', 'Article mis à jour.');
  }

  $label = crm_post('label');
  $desc  = crm_post('description');
  $kind  = crm_post('kind');
  $price = devis_number(crm_post('price'));
  if ($label === '' || mb_strlen($label) > 255 || mb_strlen($desc) > 1000 || !isset(DEVIS_KINDS[$kind]) || $price === null) {
    crm_flash('/crm-articles.php' . ($id ? "?id=$id" : ''), 'error', 'Vérifiez le libellé et le prix.');
  }
  if ($id) {
    db()->prepare('UPDATE crm_articles SET label = ?, description = ?, kind = ?, unit_price = ? WHERE id = ?')
        ->execute([$label, $desc, $kind, $price, $id]);
  } else {
    db()->prepare('INSERT INTO crm_articles (label, description, kind, unit_price) VALUES (?, ?, ?, ?)')
        ->execute([$label, $desc, $kind, $price]);
  }
  crm_flash('/crm-articles.php', 'ok', 'Article enregistré.');
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$edit = null;
if (!empty($_GET['id'])) {
  $st = db()->prepare('SELECT * FROM crm_articles WHERE id = ?');
  $st->execute([(int)$_GET['id']]);
  $edit = $st->fetch() ?: null;
}
$articles = db()->query('SELECT * FROM crm_articles ORDER BY active DESC, kind, label')->fetchAll();
$token = h(csrf_token());

crm_head('Articles');
?>
  <div class="eyebrow">Devis</div>
  <h1>Vos <em>articles</em></h1>
  <?php crm_show_flash($flash); ?>

  <section class="panel">
    <h2><?= $edit ? 'Modifier l\'article' : 'Nouvel article' ?></h2>
    <form method="post" action="/crm-articles.php">
      <input type="hidden" name="csrf" value="<?= $token ?>">
      <input type="hidden" name="id" value="<?= $edit ? (int)$edit['id'] : 0 ?>">
      <div class="crm-grid">
        <label>Libellé<input name="label" maxlength="255" required value="<?= h($edit['label'] ?? '') ?>"></label>
        <label>Prix unitaire (€)<input name="price" inputmode="decimal" required value="<?= $edit ? h(str_replace('.', ',', (string)$edit['unit_price'])) : '' ?>"></label>
        <label>Type<select name="kind"><?= crm_options(DEVIS_KINDS, $edit['kind'] ?? 'ponctuel') ?></select></label>
        <label>Description<textarea name="description" rows="3" maxlength="1000"><?= h($edit['description'] ?? '') ?></textarea></label>
      </div>
      <button class="btn btn-primary" type="submit">Enregistrer</button>
      <?php if ($edit): ?><a class="nav-link" href="/crm-articles.php" style="margin-left:16px">Annuler</a><?php endif; ?>
    </form>
  </section>

  <section class="panel">
    <h2>Liste</h2>
    <?php if (!$articles): ?><p class="note">Aucun article pour le moment.</p><?php endif; ?>
    <ul class="crm-list">
      <?php foreach ($articles as $a): ?>
        <li>
          <a href="/crm-articles.php?id=<?= (int)$a['id'] ?>"><?= h($a['label']) ?></a>
          <span><?= h(devis_euros($a['unit_price'])) ?><?= $a['kind'] === 'recurrent' ? ' / mois' : '' ?><?= $a['active'] ? '' : ' · désactivé' ?></span>
          <form method="post" action="/crm-articles.php">
            <input type="hidden" name="csrf" value="<?= $token ?>">
            <input type="hidden" name="action" value="toggle">
            <input type="hidden" name="id" value="<?= (int)$a['id'] ?>">
            <button class="btn btn-ghost btn-sm" type="submit"><?= $a['active'] ? 'Désactiver' : 'Réactiver' ?></button>
          </form>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php crm_foot();
