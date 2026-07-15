<?php

require_once __DIR__ . '/../config/config.php';

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
in_array($origin, $allowedOrigins) ?
    header("Access-Control-Allow-Origin: $origin") : null;
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$uri = strtok($_SERVER['REQUEST_URI'], '?');
match ($uri) {
    '/api/users' => require __DIR__ . '/../src/api.php',
    '/openapi.json' => serveStaticFile(__DIR__ . '/openapi.json', 'application/json; charset=utf-8'),
    '/docs.html', '/docs' => serveStaticFile(__DIR__ . '/docs.html', 'text/html; charset=utf-8'),
    default => notFound(),
};

function serveStaticFile(string $file, string $contentType): void
{
    header("Content-Type: $contentType");
    readfile($file);
}

function notFound(): void
{
    http_response_code(404);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Not found']);
}
