<?php
namespace TodosAPI\Controllers;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Slim\Views\Twig;
use TodosAPI\Middlewares\ToastMessage;
use TodosAPI\Services\ITodoService;

class TodoController {
    private ITodoService $todoService;

    public function __construct(ITodoService $todoService) {
        $this->todoService = $todoService;
    }

    public function post(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface {
        $data = $request->getParsedBody();
        $path = $request->getUri()->getPath();

        if (strpos($path, '/api') === 0) {
            // Requête API : attribuer une valeur générique à 'created_by'
            $data['created_by'] = 1;
        } else {
            // Requête Web : utiliser l'ID de l'utilisateur connecté
            if (isset($_SESSION['user']['id'])) {
                $data['created_by'] = $_SESSION['user']['id'];
            } else {
                // Gérer le cas où l'utilisateur n'est pas authentifié
                $response->getBody()->write(json_encode(['error' => 'Utilisateur non authentifié']));
                return $response
                    ->withHeader('Content-Type', 'application/json')
                    ->withStatus(401);
            }
        }
        try {
            $data['due_date'] = $data['due_date'] ? date('Y-m-d\TH:i', strtotime($data['due_date'])) : null;
            $todo = $this->todoService->createTodo($data);
            
            $response->getBody()->write(json_encode($todo));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode(['error' => $e->getMessage()]));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(400);
        }
    }

    public function getAll(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface {
        $keyword = $request->getQueryParams()['q'] ?? '';
        $assignee = $request->getQueryParams()['assignee'] ?? '';
        $todos = $this->todoService->searchTodos($keyword, $assignee);

        $response->getBody()->write(json_encode(['todos' => $todos]));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function get(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        $path = $request->getUri()->getPath();

        $todo = $this->todoService->getTodoById($args['id']);

        if (strpos($path, '/api') === 0){
            if (!$todo) {
                $response->getBody()->write(json_encode(['error' => 'Tâche non trouvée.']));
                return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
            }

            $response->getBody()->write(json_encode([
                'id' => $todo['id'],
                'title' => $todo['title'],
                'description' => $todo['description'],
                'due_date' => $todo['due_date'],
                'created_by' => $todo['created_by'],
                'assigned_to' => $todo['assigned_to'],
            ]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
        } else {
            if (!$todo) {
                ToastMessage::set('error', 'Tâche non trouvée.');
                return $response->withHeader('Location', '/')->withStatus(302);
            }
            return $this->renderView($request, $response, $todo, 200);
        }
    }

    private function renderView(ServerRequestInterface $request, ResponseInterface $response, array $args, int $codeStatus = 0): ResponseInterface {
        if ($codeStatus != 0)
        {
            $response = $response->withStatus($codeStatus);
        }
        $view = Twig::fromRequest($request);
        return $view->render($response, 'todo.twig', [
            'title' => 'Tâche ' . $args['id'] . ' - ' . $args['title'],
            'session' => $_SESSION,
            'todo' => $args,
            'error' => ToastMessage::get('error'),
            'success' => ToastMessage::get('success')
        ]);
    }
}