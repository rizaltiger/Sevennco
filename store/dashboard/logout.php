<?php
session_start();
$_SESSION = [];
session_destroy();
header('Location: ' . SITE_URL . '/dashboard/login.php');
exit;
