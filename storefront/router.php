<?php
// Router for PHP built-in server + CodeIgniter 3 (uri_protocol = REQUEST_URI)

// Trust the reverse proxy's scheme so base_url()/APP_URL generate https:// links
// (prevents mixed-content blocking of CSS/JS/AJAX on the https preview)
if (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '') === 'on') {
    $_SERVER['HTTPS'] = 'on';
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = __DIR__ . $path;
if ($path !== '/' && file_exists($file) && !is_dir($file)) {
    return false; // serve static assets directly
}
// Everything else goes through CI3 front controller
$_SERVER['PATH_INFO'] = $path;
$_SERVER['SCRIPT_NAME'] = '/index.php';
require __DIR__ . '/index.php';
