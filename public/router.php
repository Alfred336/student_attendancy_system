<?php
if (php_sapi_name() === 'cli-server') {
    $url  = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = __DIR__ . $url;
    if (is_file($file)) {
        return false;
    }
}
// Support framework routing by setting the 'url' GET parameter
// so `App::getUrl()` can parse routes the same way Apache rewrites do.
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = __DIR__ . $path;
    if (is_file($file)) {
        return false;
    }
    // Trim leading slash for consistency with .htaccess behavior
    $_GET['url'] = ltrim($path, '/');
}

require_once __DIR__ . '/index.php';