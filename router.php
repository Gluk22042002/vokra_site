<?php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if ($uri === '/' || $uri === '') {
    require __DIR__ . '/index.php';
    return true;
}

$staticExtensions = ['css', 'js', 'png', 'jpg', 'jpeg', 'gif', 'svg', 'ico', 'woff', 'woff2', 'ttf'];
$ext = pathinfo($uri, PATHINFO_EXTENSION);

if ($ext && in_array(strtolower($ext), $staticExtensions)) {
    return false;
}

$file = __DIR__ . $uri;
if (is_file($file)) {
    return false;
}

return false;
