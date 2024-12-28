<?php
namespace TodosAPI\Controllers;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use TodosAPI\Services\ICommentService;

class CommentController
{
    private ICommentService $commentService;

    public function __construct(ICommentService $commentService) {
        $this->commentService = $commentService;
    }

    public function create(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface {
        $data = $request->getParsedBody();
        $data['task_id'] = $args['taskId'];
        $data = $request->getParsedBody();
        $path = $request->getUri()->getPath();

        if (strpos($path, '/api') === 0) {
            // Requête API : attribuer une valeur générique à 'created_by'
            $data['created_by'] = 10;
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
            $comment = $this->commentService->create($data);

            $response->getBody()->write(json_encode($comment));
            return $response->withHeader('Content-Type', 'application/json');
        } catch (\Exception $e) {
            $response->getBody()->write(json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE));
            return $response
                ->withHeader('Content-Type', 'application/json')
                ->withStatus(400);
        }
    }
}