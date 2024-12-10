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
            $todo['due_date'] = $todo['due_date'] ? date('Y-m-d\TH:i', strtotime($todo['due_date'])) : null;
            
            $response->getBody()->write(json_encode($todo));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode(['error' => $e->getMessage()]));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(400);
        }
    }

    public function list(Request $request, Response $response): Response {
        $params = $request->getQueryParams();
        $keyword = $params['q'] ?? '';
        $assignee = $params['assignee'] ?? null;
        
        $todos = $this->todoService->searchTodos($keyword, $assignee);
        
        return $this->view->render($response, 'todos.twig', [
            'todos' => $todos
        ]);
    }
    
}