<?php
require __DIR__ . '/../../suivi/lib/auth.php';
start_session();
$src = file_get_contents(__DIR__ . '/login.php');
echo 'ligne pw dans login.php : ' . (strpos($src, "\$_SESSION['pw']") !== false ? 'oui' : 'NON');
echo '<br>client_id : ' . (isset($_SESSION['client_id']) ? 'présent' : 'absent');
echo '<br>pw : ' . (isset($_SESSION['pw']) ? 'présent' : 'absent');
echo '<br>compte accepté : ' . (current_client() ? 'oui' : 'non');