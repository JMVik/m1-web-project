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

    public function showAPI(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface
    {
        // Récupérer l'ID de la tâche
        $todoId = $args['id'];
    
        // Récupérer la tâche via le service
        $todo = $this->todoService->getTodoById($todoId);
    
        // Vérifier si la tâche existe
        if (!$todo) {
            $response->getBody()->write(json_encode(['error' => 'Todo not found']));
            return $response->withStatus(404)->withHeader('Content-Type', 'application/json');
        }
    
        // Vérifier les permissions
        /*
        $userId = $request->getAttribute('user_id'); // Utilisé avec AuthMiddleware
        if ($todo['assigned_to'] !== $userId || $todo['created_by'] !== $userId) {
            $response->getBody()->write(json_encode(['error' => 'You do not have access to this todo']));
            return $response->withStatus(403)->withHeader('Content-Type', 'application/json');
        }
        */
    
        // Retourner les détails de la tâche au format JSON
        $response->getBody()->write(json_encode([
            'id' => $todo['id'],
            'title' => $todo['title'],
            'description' => $todo['description'],
            'due_date' => $todo['due_date'],
            'created_by' => $todo['created_by'],
            'assigned_to' => $todo['assigned_to'],
        ]));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

}