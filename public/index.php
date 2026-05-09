<?php

declare(strict_types=1);

use App\Application\ItemService;
use App\Http\ItemsController;
use App\Infrastructure\FileLogger;
use App\Infrastructure\RemoteItemsClient;

require dirname(__DIR__) . '/vendor/autoload.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($method !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);

    return;
}

if ($path === '/') {
    echo json_encode([
        'message' => 'Items API',
        'endpoints' => ['/items'],
    ]);

    return;
}

if ($path !== '/items') {
    http_response_code(404);
    echo json_encode(['error' => 'Not found']);

    return;
}

$apiUrl = $_ENV['UPSTREAM_API_URL'] ?? 'http://localhost:8000';
$logFile = $_ENV['APP_LOG_FILE'] ?? '/tmp/api_log.txt';

$service = new ItemService(
    new RemoteItemsClient($apiUrl),
    new FileLogger($logFile),
);

$controller = new ItemsController($service);

echo json_encode($controller->index($_GET));
