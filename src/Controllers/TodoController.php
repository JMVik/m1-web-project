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

    public function show(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $todo = $this->todoService->getTodoById($args['id']);

        if (!$todo || ($todo['assigned_to'] !== $_SESSION['user']['id'] && $todo['created_by'] !== $_SESSION['user']['id'])) {
            return $response->withHeader('Location', '/')->withStatus(302);
        }

        $view = Twig::fromRequest($request);
        return $view->render($response, 'todo.twig', [
            'title' => 'Tâche ' . $todo['id'] . ' - ' . $todo['title'],
            'session' => $_SESSION,
            'todo' => $todo
        ]);
    }
}