<?php
require __DIR__ . '/../../suivi/lib/auth.php';
start_session();
$f = __DIR__ . '/login.php';
if (function_exists('opcache_invalidate')) opcache_invalidate($f, true);
$_SESSION = [];
session_destroy();
preg_match('/password_verify.*?exit;/s', file_get_contents($f), $m);
echo 'VERSION 2<pre>' . htmlspecialchars($m[0] ?? 'bloc introuvable') . '</pre>';