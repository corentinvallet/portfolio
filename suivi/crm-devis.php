<?php
require __DIR__ . '/../../suivi/lib/auth.php';
require __DIR__ . '/../../suivi/lib/nav.php';
require __DIR__ . '/../../suivi/lib/crm.php';
require __DIR__ . '/../../suivi/lib/crm-devis.php';
require __DIR__ . '/../../suivi/lib/crm-articles.php';
require __DIR__ . '/../../suivi/lib/crm-modeles.php';
require_admin();
header('Cache-Control: no-store');

$id = (int)($_GET['id'] ?? 0);
$devis = null;
if ($id) {
  $st = db()->prepare('SELECT * FROM crm_devis WHERE id = ?');
  $st->execute([$id]);
  $devis = $st->fetch();
  if (!$devis) crm_flash('/crm.php', 'error', 'Devis introuvable.');
}
$contactId = $devis ? (int)$devis['contact_id'] : (int)($_GET['contact'] ?? 0);
$st = db()->prepare('SELECT id, company FROM crm_contacts WHERE id = ?');
$st->execute([$contactId]);
$contact = $st->fetch();
if (!$contact) crm_flash('/crm.php', 'error', 'Fiche introuvable.');

$self  = $devis ? '/crm-devis.php?id=' . $id : '/crm-devis.php?contact=' . $contactId;
$error = null;
$lines = null;
$propose = $devis ? '' : devis_next_number(date('Y-m-d'));
$head  = $devis ?: ['numero' => $propose, 'issued' => date('Y-m-d'), 'valid_until' => date('Y-m-d', strtotime('+30 days')), 'status' => 'brouillon',
  'place'   => 'Prestation réalisée à distance',
  'delay'   => "6 semaines à compter de la réception de l'acompte et des contenus.",
  'payment' => 'Acompte de 30 % à la signature, solde à la livraison. Paiement par virement bancaire.'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  /* Envoi plus gros que la limite de PHP : $_POST arrive vide */
  if (!$_POST) crm_flash($self, 'error', 'Fichier trop lourd (5 Mo maximum).');
  if (!csrf_check($_POST['csrf'] ?? null)) crm_flash($self, 'error', 'Session expirée, réessayez.');

  if (crm_post('action') === 'delete' && $devis) {
    db()->prepare('DELETE FROM crm_devis_lignes WHERE devis_id = ?')->execute([$id]);
    db()->prepare('DELETE FROM crm_devis WHERE id = ?')->execute([$id]);
    if ($devis['pdf_file']) @unlink(devis_pdf_dir() . '/' . basename($devis['pdf_file']));
    crm_flash('/crm-fiche.php?id=' . $contactId, 'ok', 'Devis supprimé.');
  }

  $issued = crm_date(crm_post('issued'));
  $valid  = crm_date(crm_post('valid_until'));
  $status = isset(DEVIS_STATUS[crm_post('status')]) ? crm_post('status') : 'brouillon';
  [$lines, $error] = devis_read_lines();
  [$pdfTmp, $pdfError] = devis_read_pdf();
  if (!$error) $error = $pdfError;
  if (!$issued || !$valid || $valid < $issued) $error = 'Vérifiez les dates : la fin de validité ne peut pas précéder l\'émission.';
  $head = ['issued' => crm_post('issued'), 'valid_until' => crm_post('valid_until'), 'status' => $status] + $head;

  /* Numéro et textes du devis */
  $texts = [];
  foreach (['place' => 190, 'delay' => 500, 'payment' => 500] as $k => $max) $texts[$k] = mb_substr(crm_post($k), 0, $max);
  $numero = crm_post('numero');
  $head = ['numero' => $numero] + $texts + $head;
  /* Nouveau devis dont le numéro proposé n'a pas été touché : recalculé à l'enregistrement */
  if (!$devis && $issued && ($numero === '' || $numero === crm_post('numero_propose'))) $numero = devis_next_number($issued);
  if (!preg_match('#^[A-Za-z0-9][A-Za-z0-9./-]{0,19}$#', $numero)) {
    $error = 'Numéro invalide : 20 caractères maximum (lettres, chiffres, point, tiret ou barre oblique).';
  } else {
    $st = db()->prepare('SELECT COUNT(*) FROM crm_devis WHERE numero = ? AND id <> ?');
    $st->execute([$numero, $id]);
    if ($st->fetchColumn()) $error = "Le numéro $numero est déjà utilisé.";
  }

  if (!$error) {
    $pdo = db();
    try {
      $pdo->beginTransaction();
            $values = [$numero, $issued, $valid, $status, $texts['place'], $texts['delay'], $texts['payment']];
      if ($devis) {
        $pdo->prepare('UPDATE crm_devis SET numero = ?, issued = ?, valid_until = ?, status = ?, place = ?, delay = ?, payment = ? WHERE id = ?')
            ->execute([...$values, $id]);
        $savedId = $id;
        $pdo->prepare('DELETE FROM crm_devis_lignes WHERE devis_id = ?')->execute([$id]);
      } else {
        $pdo->prepare('INSERT INTO crm_devis (numero, issued, valid_until, status, place, delay, payment, contact_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([...$values, $contactId]);
        $savedId = (int)$pdo->lastInsertId();
      }
      $ins = $pdo->prepare('INSERT INTO crm_devis_lignes (devis_id, position, label, description, kind, unit_price, quantity, discount, amount)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
      foreach ($lines as $i => $l) {
        $ins->execute([$savedId, $i + 1, $l['label'], $l['description'], $l['kind'], $l['unit_price'], $l['quantity'], $l['discount'], $l['amount']]);
      }
      $pdo->commit();
    } catch (Throwable $e) {
      if ($pdo->inTransaction()) $pdo->rollBack();
      error_log($e->getMessage());
      crm_flash($self, 'error', 'Le devis n\'a pas pu être enregistré, réessayez.');
    }

    $msg = "Devis $numero enregistré.";
        if (isset($_POST['save_model'])) $msg .= modele_save($texts, $lines);
    if ($pdfTmp) {
      $dir  = devis_pdf_dir();
      $file = 'devis-' . $savedId . '.pdf';
      if ((is_dir($dir) || mkdir($dir, 0750, true)) && move_uploaded_file($pdfTmp, "$dir/$file")) {
        $pdo->prepare('UPDATE crm_devis SET pdf_file = ? WHERE id = ?')->execute([$file, $savedId]);
      } else {
        crm_flash('/crm-devis.php?id=' . $savedId, 'error', "Devis $numero enregistré, mais le PDF n'a pas pu être rangé.");
      }
    }
    crm_flash('/crm-devis.php?id=' . $savedId, 'ok', $msg);
  }
}

if ($lines === null) {
  $lines = [];
  if ($devis) {
    $st = db()->prepare('SELECT * FROM crm_devis_lignes WHERE devis_id = ? ORDER BY position');
    $st->execute([$id]);
    $lines = $st->fetchAll();
  }
}
if (!$devis && $_SERVER['REQUEST_METHOD'] === 'GET') [$head, $lines] = modele_apply($head, $lines);
if (!$lines) $lines = [['label' => '', 'kind' => 'ponctuel', 'unit_price' => '', 'quantity' => 1, 'discount' => 0]];

/* 1250.00 → 1250 ; 12.50 → 12,50 */
$val = fn($v) => is_numeric($v) ? str_replace('.', ',', preg_replace('/\.00$/', '', number_format((float)$v, 2, '.', ''))) : (string)$v;

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
if ($error) $flash = ['type' => 'error', 'msg' => $error . ' Si vous aviez joint un PDF, sélectionnez-le à nouveau.'];
$token = h(csrf_token());
$title = $devis ? 'Devis ' . $devis['numero'] : 'Nouveau devis';

crm_head($title);
?>
  <div class="eyebrow"><a href="/crm-fiche.php?id=<?= $contactId ?>"><?= h($contact['company']) ?></a></div>
  <h1><?= h($title) ?></h1>
  <?php crm_show_flash($flash); ?>
  <?php if (!$devis) modele_picker($contactId); ?>

  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= $token ?>">
    <section class="panel">
      <h2>En-tête</h2>
      <div class="crm-grid">
        <label>Numéro<input name="numero" maxlength="20" value="<?= h($head['numero']) ?>" required></label>
        <input type="hidden" name="numero_propose" value="<?= h($propose) ?>">
        <label>Date d'émission<input type="date" name="issued" value="<?= h($head['issued']) ?>" required></label>
        <label>Fin de validité<input type="date" name="valid_until" value="<?= h($head['valid_until']) ?>" required></label>
        <label>Statut<select name="status"><?= crm_options(DEVIS_STATUS, $head['status']) ?></select></label>
        <label>PDF du devis (5 Mo maximum)<input type="file" name="pdf" accept="application/pdf"></label>
        <label>Lieu d'exécution<input name="place" maxlength="190" value="<?= h($head['place']) ?>"></label>
        <label>Délai d'exécution<textarea name="delay" rows="2" maxlength="500"><?= h($head['delay']) ?></textarea></label>
        <label>Modalités de paiement<textarea name="payment" rows="2" maxlength="500"><?= h($head['payment']) ?></textarea></label>
      </div>
      <?php if (!empty($devis['pdf_file'])): ?>
        <p class="note"><a href="/crm-pdf.php?id=<?= $id ?>" target="_blank">Voir le PDF actuel ↗</a>. Un nouveau fichier le remplace.</p>
      <?php endif; ?>
    </section>

    <section class="panel">
      <h2>Lignes</h2>
      <div id="lines">
        <?php foreach ($lines as $l): ?>
          <div class="devis-line">
            <label class="devis-label">Libellé<input name="label[]" maxlength="255" value="<?= h($l['label']) ?>"></label>
            <label class="devis-label devis-desc">Description<textarea name="description[]" rows="2" maxlength="1000"><?= h($l['description'] ?? '') ?></textarea></label>            
            <label>Type<select name="kind[]"><?= crm_options(DEVIS_KINDS, $l['kind']) ?></select></label>
            <label>Prix (€)<input name="price[]" inputmode="decimal" value="<?= h($val($l['unit_price'])) ?>"></label>
            <label>Quantité<input name="qty[]" inputmode="decimal" value="<?= h($val($l['quantity'])) ?>"></label>
            <label>Remise (%)<input name="discount[]" inputmode="decimal" value="<?= h($val($l['discount'])) ?>"></label>
            <div class="devis-amount"><span class="label">Montant</span><output>–</output></div>
            <button type="button" class="crm-del">Retirer</button>
          </div>
        <?php endforeach; ?>
      </div>
      <?php devis_article_picker(); ?>      
      <button type="button" class="btn btn-ghost btn-sm" id="add-line">Ajouter une ligne</button>
      <div class="devis-totals">
        <div>Total ponctuel : <strong id="total-once"></strong></div>
        <div>Total récurrent : <strong id="total-monthly"></strong> / mois</div>
        <p class="note">TVA non applicable (franchise en base).</p>
      </div>
    </section>
    <button class="btn btn-primary" type="submit">Enregistrer le devis</button>
    <?php if ($devis): ?><a class="btn btn-ghost devis-new" href="/crm-devis-print.php?id=<?= $id ?>" target="_blank">Éditer le devis (PDF)</a><?php endif; ?>
    <?php modele_save_box(); ?>
  </form>

  <?php if ($devis): ?>
    <form method="post" style="margin-top:24px" onsubmit="return confirm('Supprimer ce devis et son PDF ? Action définitive.')">
      <input type="hidden" name="csrf" value="<?= $token ?>">
      <input type="hidden" name="action" value="delete">
      <button class="btn btn-ghost btn-sm" type="submit">Supprimer le devis</button>
    </form>
  <?php endif; ?>

  <script>
  (() => {
    const box = document.getElementById('lines');
    const euros = new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' });
    const num = s => Number(String(s).replace(/\s/g, '').replace(',', '.')) || 0;
    function totals() {
      let once = 0, monthly = 0;
      box.querySelectorAll('.devis-line').forEach(row => {
        const v = n => row.querySelector('[name="' + n + '[]"]').value;
        const amount = Math.round(num(v('price')) * num(v('qty')) * (100 - num(v('discount')))) / 100;
        row.querySelector('output').textContent = euros.format(amount);
        if (v('kind') === 'recurrent') monthly += amount; else once += amount;
      });
      document.getElementById('total-once').textContent = euros.format(once);
      document.getElementById('total-monthly').textContent = euros.format(monthly);
    }
    document.getElementById('add-line').addEventListener('click', () => {
      const row = box.querySelector('.devis-line').cloneNode(true);
      row.querySelectorAll('input').forEach(i => { i.value = i.name === 'qty[]' ? '1' : i.name === 'discount[]' ? '0' : ''; });
      row.querySelector('select').value = 'ponctuel';
      row.querySelector('textarea').value = '';
      box.appendChild(row);
      row.querySelector('input').focus();
      totals();
    });
    box.addEventListener('click', e => {
      if (!e.target.closest('.crm-del')) return;
      const row = e.target.closest('.devis-line');
      if (box.children.length > 1) row.remove(); else row.querySelectorAll('input').forEach(i => { i.value = ''; });
      totals();
    });
    box.addEventListener('input', totals);
    box.addEventListener('change', totals);
    totals();
  })();
  </script>
    <style>
    .devis-move{grid-column:1/-1;display:flex;justify-content:flex-end;gap:8px}
    .devis-line:first-child .move-up,.devis-line:last-child .move-down{visibility:hidden}
  </style>
  <script>
  (() => {
    const box = document.getElementById('lines');
    box.querySelectorAll('.devis-line').forEach(row => {
      row.insertAdjacentHTML('afterbegin',
        '<div class="devis-move">' +
        '<button type="button" class="btn btn-ghost btn-sm move-up">↑ Monter</button>' +
        '<button type="button" class="btn btn-ghost btn-sm move-down">↓ Descendre</button>' +
        '</div>');
    });
    box.addEventListener('click', e => {
      const btn = e.target.closest('.move-up, .move-down');
      if (!btn) return;
      const row = btn.closest('.devis-line');
      if (btn.classList.contains('move-up')) row.previousElementSibling?.before(row);
      else row.nextElementSibling?.after(row);
    });
  })();
  </script>
<?php crm_foot();
