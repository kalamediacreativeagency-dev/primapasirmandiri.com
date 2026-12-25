<?php
// Built-in PHP server router (not needed on Apache/cPanel where .htaccess handles routing)
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$full = __DIR__ . $path;
if ($path !== '/' && is_file($full)) {
    return false; // serve static asset directly
}
require __DIR__ . '/index.php';
