<?php

require __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Slim\Factory\AppFactory;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
$dotenv->required([
    'DB_HOST',
    'DB_PORT',
    'DB_NAME',
    'DB_USER',
    'JWT_SECRET',
    'JWT_EXPIRATION',
])->notEmpty();
$dotenv->required('JWT_EXPIRATION')->isInteger();

$app = AppFactory::create();

$displayErrorDetails = filter_var(
    $_ENV['APP_DEBUG'] ?? false,
    FILTER_VALIDATE_BOOLEAN
);

$app->addBodyParsingMiddleware();
$app->addRoutingMiddleware();
$app->addErrorMiddleware($displayErrorDetails, true, true);

(require __DIR__ . '/../src/router.php')($app);

$app->run();
