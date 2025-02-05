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

    public function post(ServerRequestInterface $request, ResponseInterface $response, array $args): ResponseInterface {
        $data = $request->getParsedBody();
        $data['task_id'] = $args['taskId'];
        $data['created_by'] = $_SESSION['user']['id'] ?? 1;
        $data['created_at'] = date('Y-m-d H:i:s');

        try {
            $comment = $this->commentService->post($data);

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