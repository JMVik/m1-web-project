<?php

namespace TodosAPI\Repositories;

use PDO;

class CrudRepository implements ICrudRepository
{
    protected PDO $db;
    protected string $table;
    protected array $joinTables = [];
    protected array $defaultSelects = ['t.*'];

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function post(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $values = ':' . implode(', :', array_keys($data));

        $sql = "INSERT INTO {$this->table} ($columns) VALUES ($values)";
        $stmt = $this->db->prepare($sql);

        $stmt->execute($data);
        return $this->db->lastInsertId();
    }

    public function get(int $id): ?array
    {
        $selects = implode(', ', $this->defaultSelects);
        $sql = "SELECT $selects FROM {$this->table} t";

        foreach ($this->joinTables as $join) {
            $sql .= " " . $join;
        }

        $sql .= " WHERE t.id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function getAll(array $criteria): array
    {
        $selects = implode(', ', $this->defaultSelects);
        $sql = "SELECT $selects FROM {$this->table} t";

        foreach ($this->joinTables as $join) {
            $sql .= " " . $join;
        }

        $sql .= " WHERE 1=1";
        $params = [];

        foreach ($criteria as $field => $condition) {
            if (is_array($condition)) {
                $sql .= " AND " . $condition['sql'];
                $params = array_merge($params, $condition['params']);
            } else {
                $sql .= " AND t.$field LIKE :$field";
                $params[$field] = '%' . $condition . '%';
            }
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id]);
    }
}