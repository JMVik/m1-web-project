<?php

namespace TodosAPI\Services;

use TodosAPI\Repositories\Comment\ICommentRepository;

class CommentService implements ICommentService
{
    private ICommentRepository $commentRepository;

    public function __construct(ICommentRepository $commentRepository) {
        $this->commentRepository = $commentRepository;
    }

    public function post(array $data): array {
        if (empty($data['comment'])) {
            throw new \Exception('Le commentaire ne peut pas être vide');
        }

        $commentId = $this->commentRepository->post($data);
        return $this->commentRepository->get($commentId);
    }
}