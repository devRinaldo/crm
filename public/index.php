<?php

use App\Controllers\ClientController;
use App\Controllers\DashboardController;
use App\Controllers\ProductController;
use App\Controllers\QuoteController;
use App\Database;
use App\Repositories\ClientRepository;
use App\Repositories\ProductRepository;
use App\Repositories\QuoteRepository;
use App\Services\PdfGenerator;
use App\Support\Flash;

$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    exit('Execute "composer install" antes de usar a aplicação.');
}

require_once $autoloadPath;

$configPath = __DIR__ . '/../config/config.php';
if (!file_exists($configPath)) {
    exit('Copie config/config.example.php para config/config.php e ajuste as credenciais.');
}

$config = require $configPath;

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

Database::boot($config['db']);

$clientRepository = new ClientRepository();
$productRepository = new ProductRepository();
$quoteRepository = new QuoteRepository();
$pdfGenerator = new PdfGenerator();

$dashboard = new DashboardController($clientRepository, $productRepository, $quoteRepository, $config);
$clientController = new ClientController($clientRepository, $config);
$productController = new ProductController($productRepository, $config);
$quoteController = new QuoteController($quoteRepository, $clientRepository, $productRepository, $pdfGenerator, $config);

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$routes = [
    'dashboard' => fn () => $dashboard->index(),
    'clients' => [
        'index' => fn () => $clientController->index(),
        'create' => fn () => $clientController->create(),
        'store' => fn () => requirePost(fn () => $clientController->store()),
        'edit' => fn (int $id) => $clientController->edit($id),
        'update' => fn (int $id) => requirePost(fn () => $clientController->update($id)),
        'delete' => fn (int $id) => requirePost(fn () => $clientController->destroy($id)),
        'show' => fn (int $id) => $clientController->show($id),
    ],
    'products' => [
        'index' => fn () => $productController->index(),
        'create' => fn () => $productController->create(),
        'store' => fn () => requirePost(fn () => $productController->store()),
        'edit' => fn (int $id) => $productController->edit($id),
        'update' => fn (int $id) => requirePost(fn () => $productController->update($id)),
        'delete' => fn (int $id) => requirePost(fn () => $productController->destroy($id)),
    ],
    'quotes' => [
        'index' => fn () => $quoteController->index(),
        'create' => fn () => $quoteController->create(),
        'store' => fn () => requirePost(fn () => $quoteController->store()),
        'show' => fn (int $id) => $quoteController->show($id),
        'status' => fn (int $id) => requirePost(fn () => $quoteController->updateStatus($id)),
        'regenerate' => fn (int $id) => requirePost(fn () => $quoteController->regenerate($id)),
    ],
];

function requirePost(callable $callback)
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        Flash::add('danger', 'Ação inválida.');
        header('Location: index.php');
        exit;
    }

    $callback();
}

if ($page === 'dashboard') {
    $routes['dashboard']();
    exit;
}

if (!isset($routes[$page])) {
    http_response_code(404);
    exit('Página não encontrada.');
}

$handlerGroup = $routes[$page];

if (is_callable($handlerGroup)) {
    $handlerGroup();
    exit;
}

if (!isset($handlerGroup[$action])) {
    http_response_code(404);
    exit('Ação não encontrada.');
}

$handler = $handlerGroup[$action];

if ($id !== null) {
    $handler($id);
} else {
    $handler();
}
