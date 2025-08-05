<?php
require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;
use App\Routes;

$app = AppFactory::create();
$app->addBodyParsingMiddleware(); // To handle POST/PUT JSON data

// Load routes
$routes = new Routes();
$routes($app);

$app->run();
