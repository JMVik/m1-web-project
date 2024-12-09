<?php
namespace TodosAPI\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Views\Twig;
use TodosAPI\Services\ITodoService;

class TodoController {
    private ITodoService $todoService;

    public function __construct(ITodoService $todoService) {
        $this->todoService = $todoService;
    }

    public function index(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface {
        $todos = $this->todoService->getUserTodos($_SESSION['user']['id'] ?? null);
        $view = Twig::fromRequest($request);
        return $view->render($response, 'todos/index.twig', ['todos' => $todos]);
    }

    public function create(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface {
        $data = $request->getParsedBody();
        $data['created_by'] = $_SESSION['user']['id'];
        $this->todoService->createTodo($data);
        return $response->withHeader('Location', '/todos')->withStatus(302);
    }
}