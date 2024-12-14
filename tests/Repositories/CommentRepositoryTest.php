<?php
namespace Tests\Repositories;

use PHPUnit\Framework\TestCase;
use TodosAPI\Repositories\CommentRepository;
use PDO;

class CommentRepositoryTest extends TestCase
{
    private CommentRepository $commentRepository;
    private $mockPdo;

    protected function setUp(): void
    {
        // Mock the PDO object
        $this->mockPdo = $this->createMock(PDO::class);
        $this->commentRepository = new CommentRepository($this->mockPdo);
    }

    public function testCreateComment(): void
    {
        $data = [
            'task_id' => 1,
            'created_by' => 2,
            'comment' => 'This is a comment',
        ];

        $mockStatement = $this->createMock(\PDOStatement::class);
        $mockStatement->expects($this->once())
            ->method('execute')
            ->with([
                'task_id' => $data['task_id'],
                'created_by' => $data['created_by'],
                'comment' => $data['comment'],
            ])
            ->willReturn(true);

        $this->mockPdo->method('prepare')->willReturn($mockStatement);

        // Fix: Return a string instead of an int to match the declared type
        $this->mockPdo->method('lastInsertId')->willReturn('123');

        $result = $this->commentRepository->create($data);

        // Ensure the returned value is cast back to int in your repository code
        $this->assertEquals(123, $result);
    }


    public function testFindByIdReturnsComment(): void
    {
        $expectedComment = [
            'id' => 1,
            'task_id' => 1,
            'created_by' => 2,
            'comment' => 'This is a comment',
            'creator_email' => 'user@example.com',
        ];

        $mockStatement = $this->createMock(\PDOStatement::class);
        $mockStatement->method('fetch')
            ->with(PDO::FETCH_ASSOC)
            ->willReturn($expectedComment);

        $this->mockPdo->method('prepare')->willReturn($mockStatement);

        $result = $this->commentRepository->findById(1);
        $this->assertEquals($expectedComment, $result);
    }

    public function testFindByIdReturnsNullForNonExistentComment(): void
    {
        $mockStatement = $this->createMock(\PDOStatement::class);
        $mockStatement->method('fetch')->with(PDO::FETCH_ASSOC)->willReturn(false);

        $this->mockPdo->method('prepare')->willReturn($mockStatement);

        $result = $this->commentRepository->findById(99);
        $this->assertNull($result);
    }
}
