<?php
// Dev router for PHP built-in server — emulates the .htaccess clean-URL rewrites.
// Usage: php -S 127.0.0.1:8000 dev-router.php   (run from the site root)
// Inert on production Apache: refuses to run outside the built-in server.
if (PHP_SAPI !== 'cli-server') {
    http_response_code(403);
    exit('Forbidden');
}
$root = __DIR__;
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = realpath($root . $path);

if ($path !== '/' && $file && is_file($file) && strpos($file, $root) === 0) {
    return false; // let the built-in server serve static files (css/js/png/txt/xml)
}
if ($path === '/' || $path === '/index.php') {
    require $root . '/index.php';
    return true;
}
$clean = $root . $path . '.php';
if (is_file($clean)) {
    require $clean;
    return true;
}
if (is_file($root . $path) && substr($path, -4) === '.php') {
    require $root . $path;
    return true;
}
http_response_code(404);
require $root . '/404.php';
return true;
