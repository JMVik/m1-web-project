<?php
namespace TodosAPI\Repositories\Comment;

use PDO;
use TodosAPI\Repositories\CrudRepository;

class CommentRepository extends CrudRepository implements ICommentRepository {
    protected string $table = 'comments';

    public function __construct(PDO $db) {
        parent::__construct($db);
        $this->defaultSelects = [
            't.*',
            'u.email as creator_email'
        ];
        $this->joinTables = [
            'LEFT JOIN users u ON t.created_by = u.id'
        ];
    }
}