<?php
namespace TodosAPI\Repositories\Comment;

use PDO;
use TodosAPI\Repositories\CrudRepository;

class CommentRepository extends CrudRepository implements ICommentRepository {
    protected string $table = 'comments';

    public function __construct(PDO $db) {
        parent::__construct($db);
        $this->defaultSelects = [
            'c.*',
            'u.email as creator_email'
        ];
        $this->joinTables = [
            'LEFT JOIN users u ON c.created_by = u.id'
        ];
    }
}