<?php
namespace TodosAPI\Repositories;

use PDO;

class TodoRepository implements ITodoRepository {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function findByUser(int $userId) {
        $stmt = $this->db->prepare(
            "SELECT t.*, u.email as assigned_email 
        FROM todos t 
        LEFT JOIN users u ON t.assigned_to = u.id 
        WHERE t.created_by = :userId1 OR t.assigned_to = :userId2"
        );
        $stmt->execute([
            'userId1' => $userId,
            'userId2' => $userId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create(array $data) {
        $stmt = $this->db->prepare(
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
        return $this->db->lastInsertId();
    }

    public function findById(int $id) {
        // Récupération du todo avec les informations de base
        $stmt = $this->db->prepare(
            "SELECT t.*, 
        u_assignee.email as assigned_email,
        u_creator.email as creator_email
        FROM todos t 
        LEFT JOIN users u_assignee ON t.assigned_to = u_assignee.id 
        LEFT JOIN users u_creator ON t.created_by = u_creator.id
        WHERE t.id = :id"
        );
        $stmt->execute(['id' => $id]);
        $todo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$todo) {
            return null;
        }

        // Récupération des commentaires associés
        $commentStmt = $this->db->prepare(
            "SELECT c.*, u.email as creator_email
        FROM comments c
        LEFT JOIN users u ON c.created_by = u.id
        WHERE c.task_id = :task_id
        ORDER BY c.created_at DESC"
        );
        $commentStmt->execute(['task_id' => $id]);
        $todo['comments'] = $commentStmt->fetchAll(PDO::FETCH_ASSOC);

        return $todo;
    }

    public function search(string $keyword = '', ?string $assignee = null): array {
        $sql = "SELECT t.*, 
            u_assignee.email as assigned_email,
            u_creator.email as creator_email
            FROM todos t 
            LEFT JOIN users u_assignee ON t.assigned_to = u_assignee.id 
            LEFT JOIN users u_creator ON t.created_by = u_creator.id
            WHERE 1=1";
        $params = [];

        if (!empty($keyword)) {
            $sql .= " AND (t.title LIKE :keyword_title OR t.description LIKE :keyword_desc)";
            $params['keyword_title'] = '%' . $keyword . '%';
            $params['keyword_desc'] = '%' . $keyword . '%';
        }

        if ($assignee !== null && $assignee !== '') {
            $sql .= " AND u_assignee.email LIKE :assignee";
            $params['assignee'] = '%' . $assignee . '%';
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}