<?php

declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($base && $base !== '/' && strpos($uri, $base) === 0) {
    $uri = substr($uri, strlen($base)) ?: '/';
}

$routes = require dirname(__DIR__) . '/routes/web.php';

if (isset($routes[$uri])) {
    http_response_code(200);
    echo $routes[$uri]();
    exit;
}

http_response_code(404);
echo '<h1>404 Not Found</h1><p>Route <code>' . htmlspecialchars($uri, ENT_QUOTES, 'UTF-8') . '</code> khong ton tai.</p>';
