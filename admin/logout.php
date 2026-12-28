
<?php

require_once __DIR__ . '/../config/app.php';

session_start();

$_SESSION = [];

session_destroy();

header('Location: ' . BASE_URL . 'admin/login.php');
exit;
