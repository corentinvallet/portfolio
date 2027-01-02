<?php
require __DIR__ . '/../../suivi/lib/auth.php';
require __DIR__ . '/../../suivi/lib/crm-devis.php';
require_admin();

$st = db()->prepare('SELECT numero, pdf_file FROM crm_devis WHERE id = ?');
$st->execute([(int)($_GET['id'] ?? 0)]);
$d = $st->fetch();
$path = $d && $d['pdf_file'] ? devis_pdf_dir() . '/' . basename($d['pdf_file']) : '';
if (!$path || !is_file($path)) {
  http_response_code(404);
  exit('PDF introuvable.');
}
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="Devis-' . preg_replace('/[^A-Za-z0-9.-]/', '-', $d['numero']) . '.pdf"');
header('Content-Length: ' . filesize($path));
header('Cache-Control: private, no-store');
header('X-Content-Type-Options: nosniff');
readfile($path);
