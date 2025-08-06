<?php
declare(strict_types=1);

use Controllers\AuthController;
use Core\Router\Router;
use DI\Container;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;
use Psr\Container\ContainerInterface;
use Slim\Factory\AppFactory;

return [
    'settings' => function() {
        return require __DIR__ . '/../config/settings.php';
    },
//    AuthService::class => function (ContainerInterface $container) {
//        return new AuthService(AppFactory::create(), new AuthController($container->get(Connection::class)));
//    },
    Connection:: class => function (ContainerInterface $container) {
        return DriverManager::getConnection($container->get('settings')['database']);
    },
//    Router::class => fn(Container $container) => new Router($container)


];
