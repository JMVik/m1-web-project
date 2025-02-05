<?php
namespace Tests\Services;

use PHPUnit\Framework\TestCase;
use TodosAPI\Repositories\Todo\ITodoRepository;
use TodosAPI\Services\TodoService;

class TodoServiceTest extends TestCase
{
    private $mockRepository;
    private $todoService;

    protected function setUp(): void
    {
        $this->mockRepository = $this->createMock(ITodoRepository::class);
        $this->todoService = new TodoService($this->mockRepository);
    }

    public function testGetTodoById()
    {
        $this->mockRepository->method('findById')->willReturn(['id' => 1, 'title' => 'Todo 1']);

        $todo = $this->todoService->getTodoById(1);

        $this->assertNotNull($todo);
        $this->assertEquals('Todo 1', $todo['title']);
    }

    public function testCreateTodo()
    {
        $data = [
            'title' => 'New Todo',
            'description' => 'Test',
            'created_by' => 1,
        ];

        $this->mockRepository->method('post')->willReturn(123);
        $this->mockRepository->method('findById')->willReturn(array_merge(['id' => 123], $data));

        $todo = $this->todoService->createTodo($data);

        $this->assertEquals(123, $todo['id']);
        $this->assertEquals('New Todo', $todo['title']);
    }

    public function testSearchTodos()
    {
        $this->mockRepository->method('search')->willReturn([
            ['id' => 1, 'title' => 'Search Todo'],
        ]);

        $results = $this->todoService->searchTodos('Search');

        $this->assertCount(1, $results);
        $this->assertEquals('Search Todo', $results[0]['title']);
    }
}
