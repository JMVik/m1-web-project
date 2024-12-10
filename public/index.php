<?php

use TodosAPI\Controllers\UserController;
use TodosAPI\Services\UserService;
use TodosAPI\Repositories\UserRepository;
use TodosAPI\Services\IUserService;
use TodosAPI\Repositories\IUserRepository;

use TodosAPI\Controllers\TodoController;
use TodosAPI\Services\TodoService;
use TodosAPI\Repositories\TodoRepository;
use TodosAPI\Services\ITodoService;
use TodosAPI\Repositories\ITodoRepository;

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
$container->set(IUserRepository::class, function($c) {
    return new UserRepository($c->get(PDO::class));
});

$container->set(IUserService::class, function($c) {
    return new UserService($c->get(IUserRepository::class));
});

$container->set(UserController::class, function($c) {
    return new UserController($c->get(IUserService::class));
});

$container->set(ITodoRepository::class, function($c) {
    return new TodoRepository($c->get(PDO::class));
});

$container->set(ITodoService::class, function($c) {
    return new TodoService($c->get(ITodoRepository::class));
});

$container->set(TodoController::class, function($c) {
    return new TodoController($c->get(ITodoService::class));
});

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

$app->get('/auth', [UserController::class, '__invoke']);
$app->post('/login', [UserController::class, 'login']);
$app->post('/register', [UserController::class, 'register']);
$app->get('/logout', [UserController::class, 'logout']);

$app->get('/', function (Request $request, Response $response, $args) use ($container) {
    if (!isset($_SESSION['user'])) {
        $view = Twig::fromRequest($request);
        return $view->render($response, 'home.twig', [
            'session' => $_SESSION
        ]);
    }

    $todoService = $container->get(ITodoService::class);
    $userService = $container->get(IUserService::class);

    $keyword = $request->getQueryParams()['q'] ?? '';
    $assignee = $request->getQueryParams()['assignee'] ?? '';
    $todos = (!empty($keyword) || !empty($assignee)) 
    ? $todoService->searchTodos($keyword, $assignee)
    : $todoService->getUserTodos($_SESSION['user']['id']);

    $users = $userService->getAllUsers();

    $view = Twig::fromRequest($request);
    return $view->render($response, 'home.twig', [
        'session' => $_SESSION,
        'todos' => $todos,
        'users' => $users
    ]);
});

$app->get('/todos', [TodoController::class, 'index']);
$app->post('/api/todos', [TodoController::class, 'create']);

$app->get('/todos/{id}', function (Request $request, Response $response, $args) use ($container) {
    if (!isset($_SESSION['user'])) {
        return $response->withHeader('Location', '/auth')->withStatus(302);
    }

    $todoService = $container->get(ITodoService::class);
    $todo = $todoService->getTodoById($args['id']);

    if (!$todo || ($todo['assigned_to'] !== $_SESSION['user']['id'] && $todo['created_by'] !== $_SESSION['user']['id'])) {
        return $response->withHeader('Location', '/')->withStatus(302);
    }

    $view = Twig::fromRequest($request);
    return $view->render($response, 'todo.twig', [
        'session' => $_SESSION,
        'todo' => $todo
    ]);
});

$app->run();