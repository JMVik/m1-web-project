<?php

use TodosAPI\Dependencies;
use TodosAPI\Routes;

use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use DI\Container;

require __DIR__ . '/../vendor/autoload.php';

$container = new Container();
Dependencies::configure($container);

$app = AppFactory::createFromContainer($container);

$twig = Twig::create(__DIR__ . '/../templates', ['cache' => false]);
$app->add(TwigMiddleware::create($app, $twig));

$app->addErrorMiddleware(true, true, true); # Temp for development
$app->addRoutingMiddleware();
$app->addBodyParsingMiddleware();

$app->add(function ($request, $handler) {
    session_start();
    return $handler->handle($request);
});

Routes::register($app);

$app->run();