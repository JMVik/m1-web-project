<?php
namespace Tests\Repositories;

use PDO;
use PDOStatement;
use PHPUnit\Framework\TestCase;
use TodosAPI\Repositories\Todo\TodoRepository;

class TodoRepositoryTest extends TestCase
{
    private $mockPdo;
    private $todoRepository;

    protected function setUp(): void
    {
        $this->mockPdo = $this->createMock(PDO::class);
        $this->todoRepository = new TodoRepository($this->mockPdo);
    }

    public function testCreate()
    {
        $mockStatement = $this->createMock(PDOStatement::class);
        $this->mockPdo->method('prepare')->willReturn($mockStatement);
        $mockStatement->method('execute')->willReturn(true);
        $this->mockPdo->method('lastInsertId')->willReturn('123');

        $data = [
            'title' => 'New Todo',
            'description' => 'Test Description',
            'created_by' => 1,
        ];

        $todoId = $this->todoRepository->post($data);

        $this->assertEquals(123, $todoId);
    }

    public function testFindById()
    {
        $mockStatement = $this->createMock(PDOStatement::class);
        $mockStatement->method('fetch')->willReturn([
            'id' => 1,
            'title' => 'Todo 1',
        ]);

        $this->mockPdo->method('prepare')->willReturn($mockStatement);

        $todo = $this->todoRepository->findById(1);

        $this->assertNotNull($todo);
        $this->assertEquals('Todo 1', $todo['title']);
    }

    public function testSearch()
    {
        $mockStatement = $this->createMock(PDOStatement::class);
        $mockStatement->method('fetchAll')->willReturn([
            ['id' => 1, 'title' => 'Search Todo'],
        ]);

        $this->mockPdo->method('prepare')->willReturn($mockStatement);

        $results = $this->todoRepository->search('Search');

        $this->assertCount(1, $results);
        $this->assertEquals('Search Todo', $results[0]['title']);
    }
}
