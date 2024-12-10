<?php
namespace TodosAPI\Repositories;

use PDO;

class TodoRepository implements ITodoRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function findByUser(int $userId) {
        $stmt = $this->pdo->prepare(
            "SELECT t.*, u.email as assigned_email 
            FROM todos t 
            LEFT JOIN users u ON t.assigned_to = u.id 
            WHERE t.created_by = :userId OR t.assigned_to = :userId"
        );
        $stmt->execute(['userId' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO todos (title, description, created_by, assigned_to, created_at, due_date) 
            VALUES (:title, :description, :created_by, :assigned_to, NOW(), :due_date)"
        );
        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'created_by' => $data['created_by'],
            'assigned_to' => $data['assigned_to'] ?? null,
            'due_date' => $data['due_date'] ?? null
        ]);
        return $this->pdo->lastInsertId();
    }

    public function findById(int $id) {
        $stmt = $this->pdo->prepare(
            "SELECT t.*, u.email as assigned_email 
            FROM todos t 
            LEFT JOIN users u ON t.assigned_to = u.id 
            WHERE t.id = :id"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function search(string $keyword = '', ?string $assignee = null): array {
        $sql = "SELECT t.*, u.email as assigned_email 
                FROM todos t 
                LEFT JOIN users u ON t.assigned_to = u.id 
                WHERE 1=1";
        $params = [];
        
        if (!empty($keyword)) {
            $sql .= " AND (t.title LIKE :keyword OR t.description LIKE :keyword)";
            $params[':keyword'] = '%' . $keyword . '%';
        }
        
        if ($assignee !== null && $assignee !== '') {
            $sql .= " AND u.email LIKE :assignee";
            $params[':assignee'] = '%' . $assignee . '%';
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}