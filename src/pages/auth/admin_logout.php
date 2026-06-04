<?php
// src/pages/auth/admin_logout.php
require_once dirname(__DIR__, 3) . '/src/includes/helpers.php';
$_SESSION = [];
session_destroy();
header('Location: /src/pages/auth/admin_login.php');
exit;