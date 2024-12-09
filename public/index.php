<?php

use TodosAPI\Controllers\UserController;
use TodosAPI\Services\AuthService;
use TodosAPI\Repositories\AuthRepository;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;
use DI\Container;

require __DIR__ . '/../vendor/autoload.php';

$container = new Container();

$container->set(PDO::class, function() {
    return new PDO(
        'mysql:host=mysql;dbname=todos;charset=utf8',
        'todos-user',
        'todos-pwd',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
});

// Services configuration
$container->set(AuthRepository::class, function($c) {
    return new AuthRepository($c->get(PDO::class));
});

$container->set(AuthService::class, function($c) {
    return new AuthService($c->get(AuthRepository::class));
});

$container->set(UserController::class, function($c) {
    return new UserController($c->get(AuthService::class));
});

$container->set(TodosAPI\Repositories\ITodoRepository::class, function($c) {
    return new TodosAPI\Repositories\TodoRepository($c->get(PDO::class));
});

$container->set(TodosAPI\Services\ITodoService::class, function($c) {
    return new TodosAPI\Services\TodoService($c->get(TodosAPI\Repositories\ITodoRepository::class));
});

$container->set(TodosAPI\Controllers\TodoController::class, function($c) {
    return new TodosAPI\Controllers\TodoController($c->get(TodosAPI\Services\ITodoService::class));
});

$app = AppFactory::createFromContainer($container);

$twig = Twig::create(__DIR__ . '/../templates', ['cache' => false]);
$app->add(TwigMiddleware::create($app, $twig));

$app->addErrorMiddleware(true, true, true); # Temp for development
$app->addRoutingMiddleware();

$app->get('/', function (Request $request, Response $response, $args) use ($container) {
    session_start();
    $todoService = $container->get(TodosAPI\Services\ITodoService::class);
    $todos = $_SESSION['user'] ? $todoService->getUserTodos($_SESSION['user']['id']) : [];

    $view = Twig::fromRequest($request);
    return $view->render($response, 'home.twig', [
        'session' => $_SESSION,
        'todos' => $todos
    ]);
});

$app->get('/auth', [UserController::class, '__invoke']);
$app->post('/login', [UserController::class, 'login']);
$app->post('/register', [UserController::class, 'register']);
$app->get('/logout', [UserController::class, 'logout']);

$app->get('/todos', [TodosAPI\Controllers\TodoController::class, 'index']);
$app->post('/todos', [TodosAPI\Controllers\TodoController::class, 'create']);

$app->run();