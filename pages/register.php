<?php
declare(strict_types=1);

require_once __DIR__ . '/../utils/session.php';
$session = new Session();

if ($session->logged_in()) {
    header('Location: index.php');
    exit();
}

require_once __DIR__ . '/../templates/common.tpl.php';
require_once __DIR__ . '/../templates/auth.tpl.php';

drawHeader($session);
draw_register();
drawFooter();
?>