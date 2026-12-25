<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
clear_remember_cookie();
$_SESSION = [];
session_destroy();
header('Location: ' . url('admin/login.php'));
exit;
