<?php
require_once __DIR__ . '/../includes/functions.php';
unset($_SESSION[ADMIN_SESSION_KEY]);
header('Location: ' . SITE_URL . '/admin/login.php');
exit;
