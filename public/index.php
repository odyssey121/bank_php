<?php
declare(strict_types=1);

use DI\ContainerBuilder;
use MidWare\AddJsonResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';

$app = AppFactory::create();

$app->addRoutingMiddleware();
$errorMiddleware = $app->addErrorMiddleware(true, true, true);

$dotenv = Dotenv\Dotenv::createUnsafeImmutable(__DIR__ . '/../');
$dotenv->load();


$container = (new ContainerBuilder())
    ->addDefinitions(__DIR__ . '/../src/di/container.php')
    ->build();

$app = AppFactory::createFromContainer($container);

$app->add(AddJsonResponse::class);

$app->get('/', function (ServerRequestInterface $request, ResponseInterface $response) {
    $response->getBody()->write("hello world!");
    return $response;
});


$app->run();
