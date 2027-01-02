<?php
require __DIR__ . '/../../suivi/lib/auth.php';
require __DIR__ . '/../../suivi/lib/crm.php';
require __DIR__ . '/../../suivi/lib/crm-devis.php';
require_admin();
header('Cache-Control: no-store');

$st = db()->prepare('SELECT d.*, c.company, c.contact, c.address, c.postcode, c.city, c.siren
                     FROM crm_devis d JOIN crm_contacts c ON c.id = d.contact_id WHERE d.id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$d = $st->fetch();
if (!$d) crm_flash('/crm.php', 'error', 'Devis introuvable.');

$st = db()->prepare('SELECT * FROM crm_devis_lignes WHERE devis_id = ? ORDER BY position');
$st->execute([$d['id']]);
$once = $monthly = [];
foreach ($st->fetchAll() as $l) {
  if ($l['kind'] === 'recurrent') $monthly[] = $l; else $once[] = $l;
}
$sum = fn($list) => round(array_sum(array_column($list, 'amount')), 2);
$totalOnce    = $sum($once);
$totalMonthly = $sum($monthly);
$hasDiscount  = (bool)array_filter($once, fn($l) => $l['discount'] > 0 && $l['discount'] < 100);

/* 900 € ; 12,50 € */
$eur = fn($v) => number_format((float)$v, fmod((float)$v, 1.0) == 0.0 ? 0 : 2, ',', ' ') . ' €';
$qty = fn($v) => str_replace('.', ',', (string)(float)$v);
$date = fn($s) => date('d/m/y', strtotime($s));
$days = (int)round((strtotime($d['valid_until']) - strtotime($d['issued'])) / 86400);
$footer = 'Corentin Vallet — Entrepreneur individuel · SIRET 10542320600017 · APE 62.01Z · 07130 CORNAS<br>'
        . 'TVA non applicable, article 293 B du CGI · Dispensé d\'immatriculation au RCS et au RM';
?>
<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<!-- Le titre sert de nom au fichier PDF -->
<title>Devis-<?= h($d['numero']) ?> <?= h($d['company']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Carlito:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
<style>
@page{size:A4;margin:0}
*{box-sizing:border-box}
body{margin:0;background:#ddd;color:#1a1a1a;font:10.5pt/1.3 Carlito,Calibri,sans-serif;-webkit-print-color-adjust:exact;print-color-adjust:exact}
.sheet{width:210mm;min-height:297mm;margin:20px auto;background:#fff}
.layout{width:100%;border-collapse:collapse}
.layout>thead td{height:13mm}
.layout>tfoot td{height:19mm}
.layout>tbody>tr>td{padding:0 15mm;vertical-align:top}
.foot{position:fixed;left:15mm;right:15mm;bottom:7mm;border-top:1px solid #ccc;padding-top:1mm;text-align:center;font-size:7.5pt;color:#666}
.top{display:flex;justify-content:space-between;gap:10mm;padding:0 2mm 7mm;border-bottom:1.5px solid #1a1a1a}
.name{font-size:17pt;font-weight:700}
.ei{font-size:7.5pt;font-weight:700;color:#666;margin-bottom:3mm}
.title{font-size:19pt;font-weight:700;letter-spacing:.25em;margin-bottom:3mm}
.right{text-align:right}
h2{margin:5mm 0 2mm;padding-bottom:1.5mm;border-bottom:1px solid #ddd;font-size:8.5pt;letter-spacing:.14em;text-transform:uppercase;color:#b4612a}
.items{width:100%;border-collapse:collapse}
.items th{padding:0 2mm 1mm;border-bottom:1px solid #999;font-size:7.5pt;text-transform:uppercase;color:#666;text-align:right}
.items td{padding:1.2mm 2mm;border-bottom:1px solid #999;text-align:right;vertical-align:top;font-weight:700;white-space:nowrap}
.items tr:last-child td{border-bottom:0}
.items th:first-child,.items td:first-child{text-align:left;white-space:normal;width:62%}
.desc{max-width:105mm;font-weight:400;font-size:8.5pt;color:#666;white-space:pre-line}
tr,.keep{break-inside:avoid}
.totals{margin:3mm 0 0 auto;border-collapse:collapse}
.totals td{padding:0 2mm;text-align:right}
.totals td+td{min-width:32mm;font-weight:700}
.totals .muted td:first-child{color:#666}
.totals .big td{font-size:11.5pt;font-weight:700}
.legal{margin-top:1.5mm;text-align:right;font-size:8pt;font-style:italic;color:#666}
.cols{display:grid;grid-template-columns:1fr 1fr;gap:4mm 14mm;padding:0 2mm}
.cols h2{border:0;margin:0 0 1mm;padding:0}
.sign{width:84mm;height:48mm;margin:5mm 0 0 auto;border:1px solid #999;padding:3mm 4mm}
.sign h2{border:0;margin:0}
.bar{position:sticky;top:0;display:flex;gap:10px;justify-content:center;padding:12px;background:#333}
.bar a,.bar button{font:600 14px sans-serif;padding:9px 16px;border:0;border-radius:3px;background:#fff;color:#111;text-decoration:none;cursor:pointer}
@media print{.bar{display:none}body{background:#fff}.sheet{width:auto;min-height:0;margin:0}}
@media screen{.foot{position:static;margin:0 15mm;padding-bottom:9mm}}
</style>
</head>
<body>
<div class="bar">
  <button type="button" onclick="window.print()">Imprimer / Enregistrer en PDF</button>
  <a href="/crm-devis.php?id=<?= (int)$d['id'] ?>">Retour au devis</a>
</div>
<div class="sheet">
<table class="layout">
<thead><tr><td></td></tr></thead>
<tbody><tr><td>

  <div class="top">
    <div>
      <div class="name">Corentin Vallet</div>
      <div class="ei">ENTREPRENEUR INDIVIDUEL (EI)</div>
      Création de sites web pour artisans &amp; indépendants<br>
      9 impasse des Chardonnerets, 07 130 Cornas<br>
      contact@corentinvallet.fr · 06 63 69 40 08<br>
      SIRET : 10542320600017 · APE 62.01Z
    </div>
    <div class="right">
      <div class="title">DEVIS</div>
      N° <strong><?= h($d['numero']) ?></strong><br>
      Émis le <strong><?= $date($d['issued']) ?></strong><br>
      Valable jusqu'au <strong><?= $date($d['valid_until']) ?></strong>
    </div>
  </div>

  <h2>Client</h2>
  <strong><?= h($d['company']) ?></strong><br>
  <?php if ($d['contact'] && $d['contact'] !== $d['company']): ?><?= h($d['contact']) ?><br><?php endif; ?>
  <?php if ($d['address']): ?><?= h($d['address']) ?><br><?php endif; ?>
  <?= h(trim($d['postcode'] . ' ' . mb_strtoupper($d['city']))) ?><br>
  <?php if ($d['siren']): ?>n° SIREN : <?= h($d['siren']) ?><br><?php endif; ?>
  <?php if ($d['place']): ?><p><strong>Lieu d'exécution :</strong> <?= h($d['place']) ?></p><?php endif; ?>

  <?php if ($once): ?>
    <h2>Prestations initiales</h2>
    <table class="items">
      <thead><tr><th>Désignation</th><th>Qté</th><th>Prix unit. HT</th><?php if ($hasDiscount): ?><th>Remise</th><?php endif; ?><th>Total HT</th></tr></thead>
      <tbody>
      <?php foreach ($once as $l): $free = $l['amount'] == 0; ?>
        <tr>
          <td><?= h($l['label']) ?><?php if ($l['description'] !== ''): ?><div class="desc"><?= h($l['description']) ?></div><?php endif; ?></td>
          <td><?= h($qty($l['quantity'])) ?></td>
          <td><?= $free ? 'Offert' : $eur($l['unit_price']) ?></td>
          <?php if ($hasDiscount): ?><td><?= $l['discount'] > 0 && !$free ? h($qty($l['discount'])) . ' %' : '' ?></td><?php endif; ?>
          <td><?= $free ? 'Offert' : $eur($l['amount']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div class="keep">
      <table class="totals">
        <tr class="muted"><td>Total HT</td><td><?= $eur($totalOnce) ?></td></tr>
        <tr class="big"><td>Net à payer</td><td><?= $eur($totalOnce) ?></td></tr>
      </table>
      <div class="legal">TVA non applicable, article 293 B du CGI.</div>
    </div>
  <?php endif; ?>

  <?php if ($monthly): ?>
    <div class="keep">
    <h2>Prestations récurrentes (abonnement mensuel)</h2>
    <table class="items">
      <thead><tr><th>Désignation</th><th>Périodicité</th><th>Montant HT</th></tr></thead>
      <tbody>
      <?php foreach ($monthly as $l): ?>
        <tr>
          <td><?= h($l['label']) ?><?php if ($l['quantity'] != 1): ?> (× <?= h($qty($l['quantity'])) ?>)<?php endif; ?>
            <?php if ($l['description'] !== ''): ?><div class="desc"><?= h($l['description']) ?></div><?php endif; ?></td>
          <td>Mensuelle</td>
          <td><?= $l['amount'] == 0 ? 'Offert' : $eur($l['amount']) . '/mois' ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <div class="keep">
      <table class="totals">
        <tr class="muted"><td>Net à payer à la commande pour les prestations récurrentes</td><td>0 €</td></tr>
        <tr class="big"><td>Puis abonnement mensuel</td><td><?= $eur($totalMonthly) ?>/mois</td></tr>
      </table>
      <div class="legal">TVA non applicable, article 293 B du CGI.<br>Abonnement facturé annuellement · sans engagement · résiliable avec un préavis de 30 jours.</div>
    </div>
    </div>
  <?php endif; ?>

  <div class="keep">
    <div class="cols" style="margin-top:8mm">
      <div><h2>Délai d'exécution</h2><?= h($d['delay']) ?></div>
      <div><h2>Modalités de paiement</h2><?= h($d['payment']) ?></div>
      <div><h2>Validité de l'offre</h2>Le présent devis est valable <?= $days ?> jours à compter de sa date d'émission.</div>
    </div>
    <p style="margin:4mm 0 0"><strong>Devis reçu avant l'exécution des travaux.</strong><br>
      <em style="font-size:8.5pt;color:#666">Bon pour accord — date et signature précédées de la mention manuscrite « Bon pour accord ».</em></p>
    <div class="sign"><h2>Le client — date &amp; signature</h2></div>
  </div>

</td></tr></tbody>
<tfoot><tr><td></td></tr></tfoot>
</table>
<div class="foot"><?= $footer ?></div>
</div>
</body>
</html>
