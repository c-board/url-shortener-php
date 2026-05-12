<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Cors.php';
require_once __DIR__ . '/../src/Database.php';
require_once __DIR__ . '/../src/UrlService.php';

$config = require __DIR__ . '/../src/config.php';

Cors::apply($config['cors']);

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    $database = new Database($config['database']);
    $database->initialize();
    $urlService = new UrlService($database->pdo());

    if ($method === 'POST' && $path === '/api/shorten') {
        $longUrl = file_get_contents('php://input');

        if ($longUrl === false) {
            throw new RuntimeException('Unable to read request body');
        }

        $shortId = $urlService->shortenUrl($longUrl);

        header('Content-Type: text/plain; charset=UTF-8');
        echo rtrim($config['server']['base_url'], '/') . '/' . $shortId;
        exit;
    }

    if ($method === 'GET' && preg_match('#^/([^/]+)$#', $path, $matches) === 1) {
        $longUrl = $urlService->getLongUrl($matches[1]);

        if ($longUrl !== null) {
            header("Location: {$longUrl}", true, 302);
            exit;
        }

        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'URL not found';
        exit;
    }

    http_response_code(404);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'URL not found';
} catch (Throwable) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=UTF-8');
    echo 'Error processing URL';
}
