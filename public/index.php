<?php

require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;

ini_set('display_errors', 1);
error_reporting(E_ALL);

$app = AppFactory::create();

$app->addErrorMiddleware(true, true, true);

// 🔥 DEBUG IMPORTANTE
error_log("APP STARTED");

(require __DIR__ . '/../src/router.php')($app);

$app->run();