<?php
namespace TodosAPI;

use DI\Container;
use PDO;
use TodosAPI\Controllers\{CommentController, TodoController, UserController};
use TodosAPI\Services\{CommentService, ICommentService, TodoService, UserService, ITodoService, IUserService};
use TodosAPI\Repositories\{CommentRepository,
    ICommentRepository,
    TodoRepository,
    UserRepository,
    ITodoRepository,
    IUserRepository};

class Dependencies
{
    public static function configure(Container $container): void
    {
        $container->set(PDO::class, function() {
            return new PDO(
                'mysql:host=mysql;dbname=todos;charset=utf8',
                'todos-user',
                'todos-pwd',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        });

        // Configuration des repositories
        $container->set(IUserRepository::class, function(Container $c) {
            return new UserRepository($c->get(PDO::class));
        });

        $container->set(ITodoRepository::class, function(Container $c) {
            return new TodoRepository($c->get(PDO::class));
        });

        $container->set(ICommentRepository::class, function(Container $c) {
            return new CommentRepository($c->get(PDO::class));
        });

        // Configuration des services
        $container->set(IUserService::class, function(Container $c) {
            return new UserService(
                $c->get(IUserRepository::class)
            );
        });

        $container->set(ITodoService::class, function(Container $c) {
            return new TodoService(
                $c->get(ITodoRepository::class)
            );
        });

        $container->set(ICommentService::class, function(Container $c) {
            return new CommentService(
                $c->get(ICommentRepository::class)
            );
        });

        // Configuration des contrôleurs
        $container->set(UserController::class, function(Container $c) {
            return new UserController(
                $c->get(IUserService::class)
            );
        });

        $container->set(TodoController::class, function(Container $c) {
            return new TodoController(
                $c->get(ITodoService::class)
            );
        });

        $container->set(CommentController::class, function(Container $c) {
            return new CommentController(
                $c->get(ICommentService::class)
            );
        });
    }
}