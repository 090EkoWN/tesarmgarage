<?php
// src/pages/auth/logout.php
require_once dirname(__DIR__, 3) . '/src/includes/helpers.php';
$_SESSION = [];
session_destroy();
header('Location: /public/index.php');
exit;