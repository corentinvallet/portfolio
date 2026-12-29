<?php
require __DIR__ . '/../../suivi/lib/auth.php';
require __DIR__ . '/../../suivi/lib/nav.php';
require __DIR__ . '/../../suivi/lib/crm.php';
require_admin();
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!csrf_check($_POST['csrf'] ?? null)) crm_flash('/crm.php', 'error', 'Session expirée, réessayez.');
  [$f, $err] = crm_fields();
  if ($err) crm_flash('/crm.php', 'error', $err);
  $cols = array_keys($f);
  db()->prepare('INSERT INTO crm_contacts (' . implode(', ', $cols) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')')
      ->execute(array_values($f));
  crm_flash('/crm-fiche.php?id=' . (int)db()->lastInsertId(), 'ok', 'Fiche créée.');
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$today = date('Y-m-d');
$stage = isset($_GET['stage'], CRM_STAGES[$_GET['stage']]) ? $_GET['stage'] : '';
$q     = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';

/* Relances en retard, du jour et des 7 prochains jours */
$st = db()->prepare("SELECT id, company, next_action, next_date FROM crm_contacts
                     WHERE next_date <= ? OR (next_date IS NULL AND stage NOT IN ('gagne', 'perdu'))
                     ORDER BY next_date, company");
$st->execute([date('Y-m-d', strtotime('+7 days'))]);
$todo = $st->fetchAll();

$counts = [];
foreach (db()->query('SELECT stage, COUNT(*) AS n FROM crm_contacts GROUP BY stage') as $r) {
  $counts[$r['stage']] = (int)$r['n'];
}

$where = [];
$args  = [];
if ($stage !== '') { $where[] = 'stage = ?'; $args[] = $stage; }
if ($q !== '') {
  $where[] = '(company LIKE ? OR contact LIKE ? OR city LIKE ? OR activity LIKE ?)';
  array_push($args, ...array_fill(0, 4, "%$q%"));
}
$st = db()->prepare('SELECT id, company, contact, city, stage, next_date FROM crm_contacts'
                    . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY company');
$st->execute($args);
$list = $st->fetchAll();

crm_head('Prospects et clients');
?>
  <div class="eyebrow">Suivi commercial</div>
  <h1>Prospects et <em>clients</em></h1>
  <?php crm_show_flash($flash); ?>

  <section class="panel">
    <h2>Relances à faire</h2>
    <?php if (!$todo): ?>
      <p class="note">Rien à relancer dans les 7 prochains jours.</p>
    <?php else: ?>
      <ul class="crm-list">
        <?php foreach ($todo as $t): ?>
          <li>
            <a href="/crm-fiche.php?id=<?= (int)$t['id'] ?>"><?= h($t['company']) ?></a>
            <span><?= h($t['next_action'] ?: 'Relancer') ?></span>
            <span class="<?= $t['next_date'] < $today ? 'crm-late' : '' ?>"><?php
              if (!$t['next_date']) echo 'Date à définir';
              elseif ($t['next_date'] === $today) echo "Aujourd'hui";
              else echo h(crm_day($t['next_date'])) . ($t['next_date'] < $today ? ' (en retard)' : '');
            ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <nav class="crm-pipe" aria-label="Pipeline commercial">
    <a class="btn btn-ghost <?= $stage === '' ? 'is-active' : '' ?>" href="/crm.php">Tous (<?= array_sum($counts) ?>)</a>
    <?php foreach (CRM_STAGES as $k => $label): ?>
      <a class="btn btn-ghost <?= $stage === $k ? 'is-active' : '' ?>" href="/crm.php?stage=<?= h($k) ?>"><?= h($label) ?> (<?= $counts[$k] ?? 0 ?>)</a>
    <?php endforeach; ?>
  </nav>

  <section class="panel">
    <form method="get" class="inline-form crm-search">
      <?php if ($stage !== ''): ?><input type="hidden" name="stage" value="<?= h($stage) ?>"><?php endif; ?>
      <input name="q" value="<?= h($q) ?>" placeholder="Nom, commune, activité…" aria-label="Rechercher">
      <button class="btn btn-ghost btn-sm" type="submit">Rechercher</button>
    </form>
    <?php if (!$list): ?>
      <p class="note">Aucune fiche.</p>
    <?php else: ?>
      <ul class="crm-list crm-table">
        <li class="crm-cols"><span>Nom</span><span>Contact</span><span>Étape</span><span>Relance</span></li>
        <?php foreach ($list as $c): ?>
          <li>
            <a href="/crm-fiche.php?id=<?= (int)$c['id'] ?>"><?= h($c['company']) ?></a>
            <span><?= h(implode(' · ', array_filter([$c['contact'], $c['city']]))) ?></span>
            <span class="crm-date <?= $c['next_date'] && $c['next_date'] < $today ? 'crm-late' : '' ?>"><?= $c['next_date'] ? h(crm_day($c['next_date'])) : '–' ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <details class="panel" <?= $counts ? '' : 'open' ?>>
    <summary>Nouvelle fiche</summary>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
      <?php crm_inputs([]); ?>
      <button class="btn btn-primary" type="submit">Créer la fiche</button>
    </form>
  </details>
<?php crm_foot();
