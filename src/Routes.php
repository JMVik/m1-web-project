<?php
namespace TodosAPI;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\App;
use TodosAPI\Controllers\CommentController;
use TodosAPI\Controllers\UserController;
use TodosAPI\Controllers\TodoController;
use TodosAPI\Middlewares\AuthMiddleware;
use Slim\Views\Twig;
use TodosAPI\Middlewares\ToastMessage;
use TodosAPI\Services\ITodoService;
use TodosAPI\Services\IUserService;

class Routes
{
    public static function register(App $app): void
    {
        $app->get('/auth', [UserController::class, '__invoke']);
        $app->post('/auth/login', [UserController::class, 'login']);
        $app->post('/auth/register', [UserController::class, 'register']);
        $app->get('/logout', [UserController::class, 'logout']);

        $app->group('', function ($app) {
            $app->get('/', function (Request $request, Response $response) use ($app) {
                $container = $app->getContainer();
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
                    'title' => 'Accueil',
                    'session' => $_SESSION,
                    'todos' => $todos,
                    'users' => $users,
                    'success' => ToastMessage::get('success'),
                    'searchKeywordQuery' => $keyword,
                    'searchAssigneeQuery' => $assignee
                ]);
            });
            
            $app->get('/todos/{id}', [TodoController::class, 'show']);
            $app->post('/api/todos', [TodoController::class, 'create']);
            $app->post('/web/todos', [TodoController::class, 'create']);
            $app->get('/api/todos/{id}', [TodoController::class, 'showAPI']);
            $app->post('/api/todos/{taskId}/comments', [CommentController::class, 'create']);
        })->add(AuthMiddleware::class);
    }
}