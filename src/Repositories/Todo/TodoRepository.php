<?php
namespace TodosAPI\Repositories\Todo;

use PDO;
use TodosAPI\Repositories\CrudRepository;

class TodoRepository extends CrudRepository implements ITodoRepository {
    protected string $table = 'todos';

    public function __construct(PDO $db) {
        parent::__construct($db);
        $this->defaultSelects = [
            't.*',
            'u_assignee.email as assigned_email',
            'u_creator.email as creator_email'
        ];
        $this->joinTables = [
            'LEFT JOIN users u_assignee ON t.assigned_to = u_assignee.id',
            'LEFT JOIN users u_creator ON t.created_by = u_creator.id'
        ];
    }

    public function findById(int $id): ?array {
        $todo = parent::get($id);

        if (!$todo) {
            return null;
        }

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

    public function search(string $keyword = '', string $assignee = ''): array
    {
        $criteria = [];

        if (!empty($keyword)) {
            $criteria['search'] = [
                'sql' => '(t.title LIKE :search_title OR t.description LIKE :search_desc)',
                'params' => [
                    'search_title' => '%' . $keyword . '%',
                    'search_desc' => '%' . $keyword . '%'
                ]
            ];
        }

        if ($assignee !== null && $assignee !== '') {
            $criteria['assignee'] = [
                'sql' => 'u_assignee.email LIKE :search_assignee',
                'params' => ['search_assignee' => '%' . $assignee . '%']
            ];
        }

        return $this->getAll($criteria);
    }
}