<?php

require __DIR__ . '/../vendor/autoload.php';

use Api\SalesAutopilotClient;
use Service\AppService;
use FastRoute\Dispatcher;
use FastRoute\RouteCollector;

const VIEW_ERROR = __DIR__ . '/views/error.php';
const VIEW_LISTS = __DIR__ . '/views/lists.php';
const VIEW_SUBSCRIBERS = __DIR__ . '/views/subscribers.php';
const VIEW_LAYOUT = __DIR__ . '/views/layout.php';

const ROUTE_LISTS = 'lists';
const ROUTE_SUBSCRIBERS = 'subscribers';

$client = new SalesAutopilotClient();
$service = new AppService();

$dispatcher = FastRoute\simpleDispatcher(function (RouteCollector $routes): void {
    $routes->addRoute('GET', '/lists', ROUTE_LISTS);
    $routes->addRoute('GET', '/list/{id}', ROUTE_SUBSCRIBERS);
});

$httpMethod = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

try {
    [$view, $viewData] = handleRoute(
        $dispatcher->dispatch($httpMethod, $uri),
        $client,
        $service
    );

    extract($viewData, EXTR_SKIP);
} catch (Throwable $exception) {
    http_response_code((int) $exception->getCode() ?: 500);

    $error = $exception->getMessage();
    $view = VIEW_ERROR;
}

include VIEW_LAYOUT;

function handleRoute(array $routeInfo, SalesAutopilotClient $client, AppService $service): array
{
    return match ($routeInfo[0]) {
        Dispatcher::NOT_FOUND => renderError(404, 'Az oldal nem található.'),
        Dispatcher::METHOD_NOT_ALLOWED => renderError(405, 'Nem engedélyezett kérés.'),
        Dispatcher::FOUND => handleFoundRoute($routeInfo[1], $routeInfo[2], $client, $service),
        default => renderError(500, 'Ismeretlen útválasztási hiba történt.'),
    };
}

function handleFoundRoute(string $handler, array $vars, SalesAutopilotClient $client, AppService $service): array
{
    return match ($handler) {
        ROUTE_LISTS => $service->handleListsPage($client),
        ROUTE_SUBSCRIBERS => $service->handleSubscribersPage($client, $vars['id']),
        default => renderError(404, 'Az oldal nem található.'),
    };
}

function renderError(int $statusCode, string $message): array
{
    http_response_code($statusCode);

    return [
        VIEW_ERROR,
        [
            'error' => $message,
        ],
    ];
}

