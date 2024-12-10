<?php

namespace TodosAPI\Services;

use TodosAPI\Repositories\ICommentRepository;

class CommentService implements ICommentService
{
    private ICommentRepository $commentRepository;

    public function __construct(ICommentRepository $commentRepository) {
        $this->commentRepository = $commentRepository;
    }

    public function create(array $data): array {
        if (empty($data['comment'])) {
            throw new \Exception('Le commentaire ne peut pas être vide');
        }

        $commentId = $this->commentRepository->create($data);
        return $this->commentRepository->findById($commentId);
    }
}