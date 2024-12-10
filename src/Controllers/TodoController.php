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
        return $view->render($response, 'modal.twig', ['todos' => $todos]);
    }

    public function create(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface {
        $data = $request->getParsedBody();
        $data['created_by'] = $_SESSION['user']['id'];
        try {
            $todo = $this->todoService->createTodo($data);

            $response->getBody()->write(json_encode($todo));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode([
                'error' => $e->getMessage()
            ]));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(400);
        }
    }
}