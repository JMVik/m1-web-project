<?php
namespace TodosAPI\Repositories;

use PDO;

class CommentRepository implements ICommentRepository {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function create(array $data): int {
        $stmt = $this->db->prepare(
            "INSERT INTO comments (task_id, created_by, created_at, comment) 
            VALUES (:task_id, :created_by, NOW(), :comment)"
        );

        $stmt->execute([
            'task_id' => $data['task_id'],
            'created_by' => $data['created_by'],
            'comment' => $data['comment']
        ]);

        return $this->db->lastInsertId();
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT c.*, u.email as creator_email
            FROM comments c
            LEFT JOIN users u ON c.created_by = u.id
            WHERE c.id = :id"
        );

        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }
}