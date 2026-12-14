<?php
require_once __DIR__ . '/includes/auth.php';
unset($_SESSION['biblioteca_admin']);
header('Location: index.php');
exit;
