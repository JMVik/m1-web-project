<?php

use TodosAPI\Controllers\UserController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;

require __DIR__ . '/../vendor/autoload.php';
#require __DIR__ . '/../src/Controllers/UserController.php';

$app = AppFactory::create();

$app->addErrorMiddleware(true, true, true);

$app->addRoutingMiddleware();

$app->get('/', function (Request $request, Response $response, $args) {
    $response->getBody()->write("Hello world!");
    return $response;
});

$app->get('/auth', [UserController::class, '__invoke']);

$app->run();