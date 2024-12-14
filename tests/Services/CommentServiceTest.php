<?php
namespace Tests\Services;

use PHPUnit\Framework\TestCase;
use TodosAPI\Services\CommentService;
use TodosAPI\Repositories\ICommentRepository;

class CommentServiceTest extends TestCase
{
    private CommentService $commentService;
    private $mockRepository;

    protected function setUp(): void
    {
        // Mock the repository
        $this->mockRepository = $this->createMock(ICommentRepository::class);
        $this->commentService = new CommentService($this->mockRepository);
    }

    public function testCreateValidComment(): void
    {
        $data = [
            'task_id' => 1,
            'created_by' => 2,
            'comment' => 'This is a valid comment',
        ];

        // Mock the repository behavior
        $this->mockRepository->method('create')->willReturn(123);
        $this->mockRepository->method('findById')->willReturn(array_merge($data, ['id' => 123]));

        $result = $this->commentService->create($data);

        $this->assertEquals(123, $result['id']);
        $this->assertEquals('This is a valid comment', $result['comment']);
    }

    public function testCreateEmptyCommentThrowsException(): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Le commentaire ne peut pas être vide');

        $data = [
            'task_id' => 1,
            'created_by' => 2,
            'comment' => '',
        ];

        $this->commentService->create($data);
    }
}
