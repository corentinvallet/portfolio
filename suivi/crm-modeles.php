<?php
require __DIR__ . '/../../suivi/lib/auth.php';
require __DIR__ . '/../../suivi/lib/nav.php';
require __DIR__ . '/../../suivi/lib/crm.php';
require_admin();
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? null)) crm_flash('/crm-modeles.php', 'error', 'Session expirée, réessayez.');
  $id = (int)crm_post('id');

  if (crm_post('action') === 'delete') {
    db()->prepare('DELETE FROM crm_modeles WHERE id = ?')->execute([$id]);
    crm_flash('/crm-modeles.php', 'ok', 'Modèle supprimé.');
  }

  $name = crm_post('name');
  if ($name === '' || mb_strlen($name) > 100) crm_flash('/crm-modeles.php', 'error', 'Nom obligatoire, 100 caractères maximum.');
  $st = db()->prepare('SELECT COUNT(*) FROM crm_modeles WHERE name = ? AND id <> ?');
  $st->execute([$name, $id]);
  if ($st->fetchColumn()) crm_flash('/crm-modeles.php', 'error', 'Un autre modèle porte déjà ce nom.');
  db()->prepare('UPDATE crm_modeles SET name = ? WHERE id = ?')->execute([$name, $id]);
  crm_flash('/crm-modeles.php', 'ok', 'Modèle renommé.');
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$models = db()->query('SELECT id, name, contenu FROM crm_modeles ORDER BY name')->fetchAll();
$token = h(csrf_token());

crm_head('Modèles de devis');
?>
  <div class="eyebrow">Devis</div>
  <h1>Vos <em>modèles</em></h1>
  <?php crm_show_flash($flash); ?>

  <?php if (!$models): ?>
    <section class="panel"><p class="note">Aucun modèle. Ouvrez un devis puis utilisez « Enregistrer comme modèle ».</p></section>
  <?php endif; ?>
  <?php foreach ($models as $m): ?>
    <section class="panel">
      <h2><?= h($m['name']) ?></h2>
      <p class="note"><?= h(implode(' · ', array_column(json_decode($m['contenu'], true) ?: [], 'label'))) ?></p>
      <form method="post" action="/crm-modeles.php" class="inline-form">
        <input type="hidden" name="csrf" value="<?= $token ?>">
        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
        <input name="name" maxlength="100" required value="<?= h($m['name']) ?>" aria-label="Nom du modèle">
        <button class="btn btn-ghost btn-sm" type="submit">Renommer</button>
      </form>
      <form method="post" action="/crm-modeles.php" style="margin-top:12px" onsubmit="return confirm('Supprimer ce modèle ? Action définitive.')">
        <input type="hidden" name="csrf" value="<?= $token ?>">
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
        <button class="crm-del" type="submit">Supprimer</button>
      </form>
    </section>
  <?php endforeach; ?>
<?php crm_foot();
